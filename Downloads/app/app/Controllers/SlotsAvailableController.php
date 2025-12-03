<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BookingModel;
use App\Models\LocationModel;

class SlotsAvailableController extends ResourceController
{
    public function index()
    {
        $bookingModel  = new BookingModel();
        $locationModel = new LocationModel();

        // ------------------- INPUT VALIDATION -------------------
        $requestedDate  = $this->request->getGet('date');
        $requestedCourt = $this->request->getGet('court');
        $locationId     = $this->request->getGet('location_id');

        if (!$locationId || !is_numeric($locationId)) {
            return $this->respondFail('Please provide a valid location_id parameter');
        }

        if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
            return $this->respondFail('Please provide a valid date parameter (YYYY-MM-DD)');
        }

        $today = date('Y-m-d');
        $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));
        if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
            return $this->respondFail('Date out of allowed range');
        }

        // ------------------- FETCH LOCATION -------------------
        $location = $locationModel->where('id', $locationId)->first();
        if (!$location) {
            return $this->respondFail('Invalid location_id provided');
        }

        // ------------------- COURT CONFIGURATION -------------------
        $allCourts = $this->getCourtConfigurations();
        $locationCourts = $this->getLocationWiseCourts();

        if (!isset($locationCourts[$locationId])) {
            return $this->respondFail('No courts configured for this location');
        }

        $courts = [];
        foreach ($locationCourts[$locationId] as $courtName) {
            if (isset($allCourts[$courtName])) {
                $courts[$courtName] = $allCourts[$courtName];
            }
        }

        if ($requestedCourt && !isset($courts[$requestedCourt])) {
            return $this->respondFail('Invalid court for this location');
        }

        // ------------------- DETERMINE DAY TYPE -------------------
        $dayName = date('l', strtotime($requestedDate));
        $dayType = $this->mapDayType($dayName);

        // ------------------- FETCH BOOKINGS -------------------
        $bookings = $bookingModel
            ->where('selected_date', $requestedDate)
            ->whereNotIn('status', ['cancelled', 'Cancelled', 'CANCELLED'])
            ->findAll();

        $bookedSet = $this->buildBookedSet($bookings);

        // ------------------- GENERATE SLOTS -------------------
        $result = [];
        foreach ($courts as $courtName => $courtConfig) {
            if ($requestedCourt && $requestedCourt !== $courtName) continue;

            $slots = $this->getSlotsForCourt($courtConfig, $dayName, $dayType);
            $availableSlots = $this->markAvailability($slots, $courtName, $bookedSet);

            $result[$courtName] = $availableSlots;
        }

        // ------------------- BUILD ALL LOCATIONS ARRAY -------------------
        $allLocations = [];
        $locations = $locationModel->select('id, name')->findAll();
        foreach ($locations as $loc) {
            $allLocations[] = [
                'id'     => $loc['id'],
                'name'   => $loc['name'],
                'courts' => $locationCourts[$loc['id']] ?? []
            ];
        }

        // ------------------- RESPONSE -------------------
        $monthKey = substr($requestedDate, 0, 7);

        return $this->respond([
            'status'  => true,
            'message' => "Slot availability for {$requestedDate} at location: {$location['name']}",
            'data'    => [
                'location_id'   => $locationId,
                'location_name' => $location['name'],
                'courts'        => array_keys($courts),
                'slots'         => [
                    $monthKey => [
                        $requestedDate => $result
                    ]
                ],
                'all_locations' => $allLocations
            ]
        ]);
    }

    // =====================================================================
    //                              HELPERS
    // =====================================================================

    private function respondFail(string $message, int $code = 400)
    {
        return $this->respond([
            'status'  => false,
            'message' => $message,
            'data'    => []
        ], $code);
    }

    private function mapDayType(string $day): array
    {
        switch ($day) {
            case 'Monday': case 'Tuesday': case 'Wednesday': case 'Thursday': case 'Friday':
                return array_map('strtolower', ['Mon–Fri', 'Monday to Friday', 'Tuesday–Saturday', $day]);
            case 'Saturday':
                return array_map('strtolower', ['Sat', 'Saturday']);
            case 'Sunday':
                return array_map('strtolower', ['Sun', 'Sunday']);
            default:
                return [strtolower($day)];
        }
    }

    private function buildBookedSet(array $bookings): array
    {
        $bookedSet = [];
        foreach ($bookings as $b) {
            $decoded = json_decode($b['slots'], true);
            if (!is_array($decoded)) continue;

            foreach ($decoded as $slot) {
                if (!isset($slot['court'], $slot['time'])) continue;

                $courtKey = strtolower(trim($slot['court']));
                $start24  = $this->parseSlotStartTo24($slot['time']);
                $key      = $courtKey . '|' . ($start24 ?? $this->normalizeTimeString($slot['time']));
                $bookedSet[$key] = true;
            }
        }
        return $bookedSet;
    }

    private function normalizeTimeString(string $time): string
    {
        $t = strtolower(trim($time));
        $t = str_replace(['–', '—'], '-', $t);
        $t = str_replace([' to ', ' - ', '–', '—'], '-', $t);
        $t = preg_replace('/\s+/', ' ', $t);
        return $t;
    }

    private function parseSlotStartTo24(string $slotTime): ?string
    {
        $s = str_ireplace([' to ', ' TO ', ' - ', '–', '—'], ' to ', $slotTime);
        $parts = preg_split('/\s+to\s+/i', $s);
        if (!$parts || count($parts) === 0) return null;

        $startRaw = trim($parts[0]);
        $formats = ['g:i A', 'ga', 'g A', 'G:i', 'H:i'];

        foreach ($formats as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, strtoupper($startRaw));
            if ($dt) return $dt->format('H:i');
        }

        return null;
    }

    private function markAvailability(array $slots, string $courtName, array $bookedSet): array
    {
        $availableSlots = [];
        $courtKey = strtolower(trim($courtName));

        foreach ($slots as $slot) {
            $start24 = $this->parseSlotStartTo24($slot['time']);
            $key = $courtKey . '|' . ($start24 ?? $this->normalizeTimeString($slot['time']));
            $isBooked = isset($bookedSet[$key]);

            $availableSlots[] = [
                'time'   => strtoupper($slot['time']),
                'price'  => $slot['price'],
                'type'   => $slot['type'],
                'status' => !$isBooked // true = available
            ];
        }

        return $availableSlots;
    }

    // =====================================================================
    //                        COURT CONFIGURATION
    // =====================================================================

    private function getSlotsForCourt($courtConfig, $dayName, $dayType)
    {
        $slots = [];
        $dayTypes = array_map('strtolower', is_array($dayType) ? $dayType : [$dayType]);

        foreach ($courtConfig as $category => $rules) {
            foreach ($rules as $ruleDay => $times) {
                if (in_array(strtolower(trim($ruleDay)), $dayTypes)) {
                    foreach ($times as $t) {
                        $expanded = $this->expandTimeSlots($t['time'], $t['price'], $category);
                        $slots = array_merge($slots, $expanded);
                    }
                }
            }
        }

        return $slots;
    }

    // private function expandTimeSlots(string $timeRange, int $price, string $category): array
    // {
    //     $slots = [];
    //     $timeRange = str_replace(['–', '—'], '-', $timeRange);
    //     $parts = explode('-', $timeRange);

    //     if (count($parts) !== 2) {
    //         return [[
    //             'time' => strtoupper($timeRange),
    //             'price' => $price,
    //             'type'  => $category
    //         ]];
    //     }

    //     [$start, $end] = $parts;
    //     $startTime = date_create_from_format('ga', strtolower(trim($start)));
    //     $endTime   = date_create_from_format('ga', strtolower(trim($end)));

    //     if (!$startTime || !$endTime) {
    //         return [[
    //             'time' => strtoupper($timeRange),
    //             'price' => $price,
    //             'type'  => $category
    //         ]];
    //     }

    //     if ($endTime <= $startTime) $endTime->modify('+1 day');

    //     while ($startTime < $endTime) {
    //         $slotStart = $startTime->format('g:i A');
    //         $startTime->modify('+1 hour');
    //         if ($startTime > $endTime) break;
    //         $slotEnd = $startTime->format('g:i A');

    //         $slots[] = [
    //             'time'  => strtoupper($slotStart . ' to ' . $slotEnd),
    //             'price' => $price,
    //             'type'  => $category
    //         ];
    //     }

    //     return $slots;
    // }
    private function expandTimeSlots(string $timeRange, int $price, string $category): array
{
    $slots = [];

    // Normalize all dash types
    $timeRange = str_replace(['–', '—'], '-', $timeRange);
    $parts = explode('-', $timeRange);

    if (count($parts) !== 2) {
        return [[
            'time'  => strtoupper(trim($timeRange)),
            'price' => $price,
            'type'  => $category
        ]];
    }

    [$start, $end] = array_map('trim', $parts);

    // Try multiple time formats for parsing
    $formats = ['g:i A', 'g A', 'ga', 'H:i', 'G:i'];
    $startTime = $endTime = null;

    foreach ($formats as $fmt) {
        if (!$startTime) $startTime = \DateTime::createFromFormat($fmt, strtoupper($start));
        if (!$endTime)   $endTime   = \DateTime::createFromFormat($fmt, strtoupper($end));
    }

    if (!$startTime || !$endTime) {
        // Parsing failed, return as-is
        return [[
            'time'  => strtoupper(trim($timeRange)),
            'price' => $price,
            'type'  => $category
        ]];
    }

    if ($endTime <= $startTime) $endTime->modify('+1 day');

    // Generate 1-hour slots
    while ($startTime < $endTime) {
        $slotStart = $startTime->format('g:i A');
        $startTime->modify('+1 hour');
        if ($startTime > $endTime) break;
        $slotEnd = $startTime->format('g:i A');

        $slots[] = [
            'time'  => strtoupper($slotStart . ' to ' . $slotEnd),
            'price' => $price,
            'type'  => $category
        ];
    }

    return $slots;
}


    private function getLocationWiseCourts(): array
    {
        return [
            1 => ['Badminton Court 1', 'Badminton Court 2', 'Badminton Court 3', 'Badminton Court 4', 'Pickle Ball (Indoor)', 'BasketBall Court', 'Cricket Nets'],
            2 => ['Badminton Court 1', 'Badminton Court 2', 'Badminton Court 3', 'Badminton Court 4', 'Pickle Ball (Indoor)', 'BasketBall Court', 'Cricket Nets'],
        ];
    }

    private function getCourtConfigurations(): array
    {
        return [
            'Badminton Court 1' => $this->badmintonConfig(),
            'Badminton Court 2' => $this->badmintonConfig(),
            'Badminton Court 3' => $this->badmintonConfig(),
            'Badminton Court 4' => $this->badmintonConfig(),
            'Pickle Ball (Indoor)' => $this->pickleConfig(),
            'BasketBall Court' => $this->basketballConfig(),
            'Cricket Nets' => $this->cricketConfig()
        ];
    }

    // =====================================================================
    //                        SPORT-SPECIFIC CONFIGS
    // =====================================================================

    private function badmintonConfig(): array
    {
        return [
            'Happy Hours' => [
                'Mon–Fri' => [
                    ['time' => '9AM–5PM', 'price' => 200],
                    ['time' => '10PM–12AM', 'price' => 200]
                ],
                'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
                'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
            ],
            'Prime Hours' => [
                'Mon–Fri' => [
                    ['time' => '6AM–9AM', 'price' => 300],
                    ['time' => '5PM–10PM', 'price' => 300]
                ],
                'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
                'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
            ]
        ];
    }

    private function pickleConfig(): array
    {
        return [
            'Happy Hours' => [
                'Mon–Fri' => [
                    ['time' => '9AM–5PM', 'price' => 400],
                    ['time' => '10PM–12AM', 'price' => 400]
                ],
                'Sat' => [['time' => '10AM–11PM', 'price' => 400]],
                'Sun' => [['time' => '12PM–11PM', 'price' => 400]]
            ],
            'Prime Hours' => [
                'Mon–Fri' => [
                    ['time' => '6AM–9AM', 'price' => 600],
                    ['time' => '5PM–10PM', 'price' => 600]
                ],
                'Sat' => [['time' => '6AM–10AM', 'price' => 600]],
                'Sun' => [['time' => '6AM–12PM', 'price' => 600]]
            ]
        ];
    }

    private function basketballConfig(): array
    {
        return [
            'Regular Hours' => [
                'Mon–Fri' => [
                    ['time' => '6:00 AM – 7:00 AM', 'price' => 750],
                    ['time' => '8:00 AM – 5:00 PM', 'price' => 1200],
                    ['time' => '10:00 PM – 12:00 AM', 'price' => 1200]
                ],
                'Saturday' => [
                    ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
                    ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
                    ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
                ],
                'Sunday' => [
                    ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
                    ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
                    ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
                ]
            ]
        ];
    }


    private function cricketConfig(): array
    {
        return [
            'Without Bowling Machine' => [
                'Monday' => [['time' => 'All Day', 'price' => 500]],
                'Tuesday–Saturday' => [
                    ['time' => '8:30AM–4:30PM', 'price' => 500],
                    ['time' => '7:00PM–12:00AM', 'price' => 800]
                ],
                'Sunday' => [
                    ['time' => '6AM–10AM', 'price' => 500],
                    ['time' => '1PM–12AM', 'price' => 800]
                ]
            ],
            'With Bowling Machine' => [
                'Monday' => [['time' => 'All Day', 'price' => 1000]],
                'Tuesday–Saturday' => [
                    ['time' => '8:30AM–4:30PM', 'price' => 1000],
                    ['time' => '7:00PM–12:00AM', 'price' => 1500]
                ],
                'Sunday' => [
                    ['time' => '6AM–10AM', 'price' => 1000],
                    ['time' => '1PM–12AM', 'price' => 1500]
                ]
            ]
        ];
    }
}
