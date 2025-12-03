<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BookingModel;
use App\Models\LocationModel;
use App\Models\BlockedSlotsModel;


class Fetchslots extends ResourceController
{
  
    protected $bookingModel;
    protected $blockedModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->blockedModel = new BlockedSlotsModel();
    }

    /**
     * GET /fetch-slots?date=YYYY-MM-DD&court=Optional%20Court%20Name
     */
    public function index()
    {
        // input
        $requestedDate  = $this->request->getGet('date');
        $requestedCourt = $this->request->getGet('court'); // optional

        // validation
        if (! $requestedDate || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
            return $this->respond([
                'status' => false,
                'message' => 'Please provide a valid date parameter (YYYY-MM-DD)',
                'data' => []
            ], 400);
        }

        $today = date('Y-m-d');
        $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));
        if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
            return $this->respond([
                'status' => false,
                'message' => 'Date out of allowed range',
                'data' => []
            ], 400);
        }

        // court config (kept same as your original)
        $courts = $this->courtConfig();

        if ($requestedCourt && ! isset($courts[$requestedCourt])) {
            return $this->respond([
                'status' => false,
                'message' => 'Invalid court name',
                'data' => []
            ], 400);
        }

        // day mapping
        $dayName = date('l', strtotime($requestedDate));
        $dayType = $this->mapDayType($dayName);

        // --- fetch admin-blocked slots for this date ---
        $blockedRows = $this->blockedModel->where('date', $requestedDate)->findAll();
        $blockedMap = [];
        foreach ($blockedRows as $b) {
            $courtKey = strtolower(trim($b['court_name']));
            $slotKey  = strtolower($this->normalizeTimeString($b['slot_time']));
            $blockedMap[$courtKey][$slotKey] = true;
        }

        // --- fetch bookings for this date ---
        $bookings = $this->bookingModel
            ->where('selected_date', $requestedDate)
            ->whereNotIn('status', ['cancelled', 'Cancelled', 'CANCELLED'])
            ->findAll();

        // build booked set keyed by "lowercourt|HH:MM" (start time 24h)
        $bookedSet = [];
        foreach ($bookings as $b) {
            $decoded = json_decode($b['slots'], true);
            if (! is_array($decoded)) continue;

            foreach ($decoded as $slot) {
                if (! isset($slot['court'], $slot['time'])) continue;

                // only include if court matches; this prevents cross-court collisions
                $courtDb = strtolower(trim($slot['court']));
                $start24 = $this->parseSlotStartTo24($slot['time']);

                if ($start24) {
                    $key = $courtDb . '|' . $start24; // e.g. "badminton court 1|10:00"
                    $bookedSet[$key] = true;
                } else {
                    // fallback: normalized entire string
                    $key = $courtDb . '|' . $this->normalizeTimeString($slot['time']);
                    $bookedSet[$key] = true;
                }
            }
        }

        // --- generate slots for selected courts ---
        $result = [];
        $selectedCourts = $requestedCourt ? [$requestedCourt => $courts[$requestedCourt]] : $courts;

        foreach ($selectedCourts as $courtName => $courtConfig) {
            // generate expanded slots for this court and day
            $slots = $this->getSlotsForCourt($courtConfig, $dayName, $dayType);

            $availableSlots = [];
            $courtKey = strtolower(trim($courtName));

            foreach ($slots as $slot) {
                // slot has 'time' (display) and 'time24' (start time HH:MM)
                $start24 = $slot['time24'] ?? $this->parseSlotStartTo24($slot['time']);
                $isBooked = false;
                $isBlocked = false;

                if ($start24) {
                    $key = $courtKey . '|' . $start24;
                    $isBooked = isset($bookedSet[$key]);
                } else {
                    // fallback using normalized full string
                    $key = $courtKey . '|' . $this->normalizeTimeString($slot['time']);
                    $isBooked = isset($bookedSet[$key]);
                }

                // admin blocked check (normalize both ways)
                $blockKey = strtolower($this->normalizeTimeString($slot['time']));
                $isBlocked = isset($blockedMap[$courtKey][$blockKey]) ?? false;

                $availableSlots[] = [
                    'time'   => strtoupper($slot['time']),
                    'price'  => $slot['price'],
                    'type'   => $slot['type'],
                    'booked' => $isBooked,
                    'blocked'=> $isBlocked,
                    'available' => (!$isBooked && !$isBlocked)
                ];
            }

            $result[$courtName] = $availableSlots;
        }

        $monthKey = substr($requestedDate, 0, 7);

        return $this->respond([
            'status' => true,
            'message' => "Slots availability for {$requestedDate}" . ($requestedCourt ? " at $requestedCourt" : ''),
            'data' => [
                $monthKey => [
                    $requestedDate => $result
                ]
            ]
        ]);
    }

    // ---------------- HELPERS ----------------

    /**
     * Return full court configuration (your original structure)
     */
    private function courtConfig(): array
    {
        return [
            'Badminton Court 1' => [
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
            ],
            'Badminton Court 2' => [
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
            ],
            'Badminton Court 3' => [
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
            ],
            'Badminton Court 4' => [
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
            ],
            'Pickle Ball (Indoor)' => [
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
            ],
            'BasketBall Court' => [
                'Monday to Friday' => [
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
            ],
            'Cricket Nets' => [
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
            ]
        ];
    }

    /**
     * Determine which day types match (so "Mon–Fri" or "Monday to Friday" rules)
     */
    private function mapDayType($day)
    {
        switch ($day) {
            case 'Monday': case 'Tuesday': case 'Wednesday': case 'Thursday': case 'Friday':
                return ['Mon–Fri', 'Monday to Friday', 'Tuesday–Saturday', $day];
            case 'Saturday':
                return ['Sat', 'Saturday'];
            case 'Sunday':
                return ['Sun', 'Sunday'];
            default:
                return [$day];
        }
    }

    /**
     * Build time slots for a court config for the given day
     */
    private function getSlotsForCourt($courtConfig, $dayName, $dayType)
    {
        $slots = [];

        foreach ($courtConfig as $category => $days) {
            foreach ($days as $ruleDay => $timeRanges) {
                // is this rule applicable to current day?
                if (! in_array($ruleDay, (array) $dayType)) continue;

                foreach ($timeRanges as $range) {
                    if (! isset($range['time'], $range['price'])) continue;

                    $expanded = $this->expandTimeSlots($range['time'], $range['price'], $category);
                    $slots = array_merge($slots, $expanded);
                }
            }
        }

        return $slots;
    }

    /**
     * Expand a time-range like "9AM–5PM" or "6:00 AM – 7:00 AM" into hourly slots.
     * Returns array of slots with fields: time (display), time24 (start HH:MM), price, type
     */
    private function expandTimeSlots($timeRange, $price, $category)
    {
        $slots = [];

        // normalize dash characters
        $timeRange = str_replace(['–', '—'], '-', $timeRange);
        $timeRangeTrim = trim($timeRange);

        // special "All Day"
        if (stripos($timeRangeTrim, 'all day') !== false) {
            $slots[] = [
                'time'  => 'ALL DAY',
                'time24'=> '00:00',
                'price' => $price,
                'type'  => $category
            ];
            return $slots;
        }

        // split into start and end
        // Many formats exist. We'll try DateTime parsing but also fallback.
        // First try to split on '-'
        if (strpos($timeRangeTrim, '-') === false) {
            // single token -> return raw
            $slots[] = [
                'time'  => strtoupper($timeRangeTrim),
                'time24'=> null,
                'price' => $price,
                'type'  => $category
            ];
            return $slots;
        }

        [$startRaw, $endRaw] = array_map('trim', explode('-', $timeRangeTrim, 2));

        // Normalize formats like "9AM" -> "9:00 AM"
        $startNormalized = $this->ensureMinutes($startRaw);
        $endNormalized   = $this->ensureMinutes($endRaw);

        // Try parsing with DateTime
        $startDT = $this->parseFlexibleTime($startNormalized);
        $endDT   = $this->parseFlexibleTime($endNormalized);

        if (! $startDT || ! $endDT) {
            // fallback: return single chunk
            $slots[] = [
                'time'  => strtoupper($timeRangeTrim),
                'time24'=> null,
                'price' => $price,
                'type'  => $category
            ];
            return $slots;
        }

        // if end <= start, assume end is next day
        if ($endDT <= $startDT) {
            $endDT->modify('+1 day');
        }

        // generate hourly slots; each slot is e.g. "9:00 AM to 10:00 AM"
        $cursor = clone $startDT;
        while ($cursor < $endDT) {
            $slotStart12 = $cursor->format('g:i A');
            $slotStart24 = $cursor->format('H:i');

            $cursor->modify('+1 hour');
            if ($cursor > $endDT && $cursor->format('H:i') !== $endDT->format('H:i')) {
                // if last chunk doesn't fill full hour, we still include it as partial slot only if start < end
                if ($cursor > $endDT) {
                    // compute end display from endDT
                    $slotEnd12 = $endDT->format('g:i A');
                } else {
                    $slotEnd12 = $cursor->format('g:i A');
                }
            } else {
                $slotEnd12 = $cursor->format('g:i A');
            }

            $slots[] = [
                'time'   => strtoupper($slotStart12 . ' to ' . $slotEnd12),
                'time24' => $slotStart24,
                'price'  => $price,
                'type'   => $category
            ];

            // prevent infinite loop
            if ($cursor->format('U') === $endDT->format('U')) break;
        }

        return $slots;
    }

    /**
     * Ensure string has minutes (e.g. "9AM" -> "9:00 AM")
     */
    private function ensureMinutes($t)
    {
        $t = trim($t);
        // if contains colon, keep as is
        if (strpos($t, ':') !== false) return $t;

        // if ends with AM/PM (e.g. 9AM), insert :00
        if (preg_match('/\d+(am|pm)$/i', $t)) {
            return preg_replace('/(\d+)(am|pm)$/i', '$1:00 $2', $t);
        }

        return $t;
    }

    /**
     * Try multiple formats to parse a time string to DateTime object
     */
    private function parseFlexibleTime($str)
    {
        $str = trim($str);
        $formats = [
            'g:i A', // 9:00 AM
            'g A',   // 9 AM
            'ga',    // 9AM
            'G:i',   // 09:00 (24h)
            'H:i'    // 24h with leading zero
        ];

        foreach ($formats as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $str);
            if ($dt !== false) return $dt;
        }

        // as last attempt, try DateTime constructor (can handle many english formats)
        try {
            $dt = new \DateTime($str);
            return $dt;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Normalize a time string (lowercase, unified separators) for map keys
     */
    private function normalizeTimeString(string $time): string
    {
        $t = strtolower(trim($time));
        $t = str_replace(['–', '—'], '-', $t);
        $t = preg_replace('/\s+/', ' ', $t);
        $t = str_replace([' to ', ' - '], '-', $t); // unify
        return trim($t);
    }

    /**
     * Parse the start time of a slot string and return HH:MM (24-hour) or null.
     * Accepts many variants: "9AM", "9:00 AM to 10:00 AM", "6:00 AM – 7:00 AM"
     */
    private function parseSlotStartTo24(string $slotTime): ?string
    {
        $s = strtolower($slotTime);
        $s = str_replace(['–', '—'], ' to ', $s);
        // split on ' to ' if available
        $parts = preg_split('/\s+to\s+/i', $s);
        if (! $parts || count($parts) === 0) return null;

        $startRaw = trim($parts[0]);
        $startNormalized = $this->ensureMinutes($startRaw);

        $dt = $this->parseFlexibleTime($startNormalized);
        if (! $dt) return null;

        return $dt->format('H:i');
    }

    
    
    // public function index()
    // {
    //     $bookingModel = new BookingModel();
        
        
    //     $courts = [
    //         'Badminton Court 1' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 2' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 3' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 4' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Pickle Ball (Indoor)' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 400],
    //                     ['time' => '10PM–12AM', 'price' => 400]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 400]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 400]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 600],
    //                     ['time' => '5PM–10PM', 'price' => 600]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 600]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 600]]
    //             ]
    //         ],
    //         'BasketBall Court' => [
    //             'Monday to Friday' => [
    //                 ['time' => '6:00 AM – 7:00 AM', 'price' => 750],
    //                 ['time' => '8:00 AM – 5:00 PM', 'price' => 1200],
    //                 ['time' => '10:00 PM – 12:00 AM', 'price' => 1200]
    //             ],
    //             'Saturday' => [
    //                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
    //             ],
    //             'Sunday' => [
    //                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
    //             ]
    //         ],
    //         'Cricket Nets' => [
    //             'Without Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 500]],
    //                 'Tuesday–Saturday' => [
    //                     ['time' => '8:30AM–4:30PM', 'price' => 500],
    //                     ['time' => '7:00PM–12:00AM', 'price' => 800]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AM–10AM', 'price' => 500],
    //                     ['time' => '1PM–12AM', 'price' => 800]
    //                 ]
    //             ],
    //             'With Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 1000]],
    //                 'Tuesday–Saturday' => [
    //                     ['time' => '8:30AM–4:30PM', 'price' => 1000],
    //                     ['time' => '7:00PM–12:00AM', 'price' => 1500]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AM–10AM', 'price' => 1000],
    //                     ['time' => '1PM–12AM', 'price' => 1500]
    //                 ]
    //             ]
    //         ]
    //     ];
        
    //     // ------------------- INPUT VALIDATION -------------------
    //     $requestedDate  = $this->request->getGet('date');
    //     $requestedCourt = $this->request->getGet('court');

    //     if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
    //         return $this->respond(['status' => false, 'message' => 'Please provide a valid date parameter (YYYY-MM-DD)', 'data' => []], 400);
    //     }

    //     $today = date('Y-m-d');
    //     $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));
    //     if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
    //         return $this->respond(['status' => false, 'message' => 'Date out of allowed range', 'data' => []], 400);
    //     }

    //     if ($requestedCourt && !isset($courts[$requestedCourt])) {
    //         return $this->respond(['status' => false, 'message' => 'Invalid court name', 'data' => []], 400);
    //     }

    //     $dayName = date('l', strtotime($requestedDate));
    //     $dayType = $this->mapDayType($dayName);

    //     $result = [];

    //     // ------------------- SLOT GENERATION -------------------
    //     foreach ($courts as $courtName => $courtConfig) {
    //         if ($requestedCourt && $requestedCourt !== $courtName) continue;

    //         $slots = $this->getSlotsForCourt($courtConfig, $dayName, $dayType);

    //         // ------------------- FETCH BOOKINGS FOR THIS DATE -------------------
    //         // fetch all bookings for requested date (we will check court inside decoded slots)
    //         $bookings = $bookingModel
    //             ->where('selected_date', $requestedDate)
    //             ->whereNotIn('status', ['cancelled', 'Cancelled', 'CANCELLED'])
    //             ->findAll();

    //         // Build a set of booked keys: "lowercourt|HH:MM" (start time in 24h)
    //         $bookedSet = [];

    //         foreach ($bookings as $b) {
    //             $decoded = json_decode($b['slots'], true);
    //             if (!is_array($decoded)) continue;

    //             foreach ($decoded as $slot) {
    //                 if (!isset($slot['court'], $slot['time'])) continue;

    //                 // ensure court matches this courtName (defensive)
    //                 if (strtolower(trim($slot['court'])) !== strtolower(trim($courtName))) continue;

    //                 $start24 = $this->parseSlotStartTo24($slot['time']);
    //                 if ($start24) {
    //                     $key = strtolower(trim($slot['court'])) . '|' . $start24; // e.g. "badminton court 1|10:00"
    //                     $bookedSet[$key] = true;
    //                 } else {
    //                     // fallback: use normalized whole string if parsing failed
    //                     $key = strtolower(trim($slot['court'])) . '|' . $this->normalizeTimeString($slot['time']);
    //                     $bookedSet[$key] = true;
    //                 }
    //             }
    //         }

    //         // ------------------- MARK SLOT AVAILABILITY -------------------
    //         $availableSlots = [];
    //         foreach ($slots as $slot) {
    //             $start24 = $this->parseSlotStartTo24($slot['time']);
    //             $courtKey = strtolower(trim($courtName));
    //             $isBooked = false;
                
    //             // Admin-Blocked Slots
    //             $blockKey = strtolower($this->normalizeTimeString($slot['time']));
    //             $isBlocked = isset($blockedMap[$courtKey][$blockKey]);

                
    //             if ($start24) {
    //                 $key = $courtKey . '|' . $start24;
    //                 $isBooked = isset($bookedSet[$key]);
    //             } else {
    //                 // fallback compare normalized full string
    //                 $key = $courtKey . '|' . $this->normalizeTimeString($slot['time']);
    //                 $isBooked = isset($bookedSet[$key]);
    //             }

    //             $availableSlots[] = [
    //                 'time'   => strtoupper($slot['time']),
    //                 'price'  => $slot['price'],
    //                 'type'   => $slot['type'],
    //                 'status' => !$isBooked // false = booked
    //             ];
    //         }

    //         $result[$courtName] = $availableSlots;
    //     }

    //     $monthKey = substr($requestedDate, 0, 7);

    //     return $this->respond([
    //         'status'  => true,
    //         'message' => "Slots availability for $requestedDate" . ($requestedCourt ? " at $requestedCourt" : ''),
    //         'data'    => [
    //             $monthKey => [
    //                 $requestedDate => $result
    //             ]
    //         ]
    //     ]);
    // }

    // // ------------------- HELPERS -------------------

    // private function mapDayType($day)
    // {
    //     switch ($day) {
    //         case 'Monday': case 'Tuesday': case 'Wednesday': case 'Thursday': case 'Friday':
    //             return ['Mon–Fri', 'Monday to Friday', 'Tuesday–Saturday', $day];
    //         case 'Saturday':
    //             return ['Sat', 'Saturday'];
    //         case 'Sunday':
    //             return ['Sun', 'Sunday'];
    //         default:
    //             return [$day];
    //     }
    // }

    // private function getSlotsForCourt($courtConfig, $dayName, $dayType)
    // {
    //     $slots = [];
    //     $dayTypes = is_array($dayType) ? $dayType : [$dayType];

    //     foreach ($courtConfig as $category => $rules) {
    //         foreach ($rules as $ruleDay => $times) {
    //             if (in_array($ruleDay, $dayTypes)) {
    //                 foreach ($times as $t) {
    //                     $expanded = $this->expandTimeSlots($t['time'], $t['price'], $category);
    //                     $slots = array_merge($slots, $expanded);
    //                 }
    //             }
    //         }
    //     }
    //     return $slots;
    // }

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

    // // Normalize a time string to a consistent lowercased compact form
    // private function normalizeTimeString(string $time): string
    // {
    //     $t = strtolower(trim($time));
    //     $t = str_replace(['–', '—'], '-', $t);
    //     $t = str_replace([' to ', ' - ', '–', '—'], '-', $t);
    //     $t = preg_replace('/\s+/', ' ', $t);
    //     return $t;
    // }

    // // Parse the start time from a slot string and return 'HH:MM' (24-hour) or null if cannot parse
    // private function parseSlotStartTo24(string $slotTime): ?string
    // {
    //     // normalize separators then split
    //     $s = str_ireplace([' to ', ' TO ', ' - ', '–', '—'], ' to ', $slotTime);
    //     $parts = preg_split('/\s+to\s+/i', $s);
    //     if (!$parts || count($parts) === 0) return null;

    //     $startRaw = trim($parts[0]);

    //     // Try multiple formats: "g:i A", "ga" (e.g. 9AM), "g A" etc.
    //     $formats = ['g:i A', 'ga', 'g A', 'G:i', 'H:i'];

    //     foreach ($formats as $fmt) {
    //         $dt = \DateTime::createFromFormat($fmt, strtoupper($startRaw));
    //         if ($dt) {
    //             return $dt->format('H:i'); // 24-hour consistent key
    //         }
    //     }

    //     // try adding minutes if missing (e.g. "9AM" -> "9:00 AM")
    //     if (preg_match('/^\d{1,2}(am|pm)$/i', $startRaw)) {
    //         $dt = \DateTime::createFromFormat('ga', strtoupper($startRaw));
    //         if ($dt) return $dt->format('H:i');
    //     }

    //     // fallback: try to extract numbers
    //     if (preg_match('/^(\d{1,2}):?(\d{0,2})\s*(am|pm)?/i', $startRaw, $m)) {
    //         $h = intval($m[1]);
    //         $mi = isset($m[2]) && $m[2] !== '' ? intval($m[2]) : 0;
    //         $ampm = isset($m[3]) ? strtolower($m[3]) : null;
    //         if ($ampm === 'pm' && $h < 12) $h += 12;
    //         if ($ampm === 'am' && $h === 12) $h = 0;
    //         return sprintf('%02d:%02d', $h, $mi);
    //     }

    //     return null;
    // }
    
    // public function indexNew()
    // {
    //     $bookingModel = new BookingModel();

    //     // Court slot prices
    //     $courts = [
    //         'Badminton Court 1' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 2' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 3' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 4' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Pickle Ball (Indoor)' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 400],
    //                     ['time' => '10PM–12AM', 'price' => 400]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 400]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 400]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 600],
    //                     ['time' => '5PM–10PM', 'price' => 600]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 600]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 600]]
    //             ]
    //         ],
    //         'BasketBall Court' => [
    //             'Monday to Friday' => [
    //                 ['time' => '6:00 AM – 7:00 AM', 'price' => 750],
    //                 ['time' => '8:00 AM – 5:00 PM', 'price' => 1200],
    //                 ['time' => '10:00 PM – 12:00 AM', 'price' => 1200]
    //             ],
    //             'Saturday' => [
    //                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
    //             ],
    //             'Sunday' => [
    //                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
    //             ]
    //         ],
    //         'Cricket Nets' => [
    //             'Without Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 500]],
    //                 'Tuesday–Saturday' => [
    //                     ['time' => '8:30AM–4:30PM', 'price' => 500],
    //                     ['time' => '7:00PM–12:00AM', 'price' => 800]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AM–10AM', 'price' => 500],
    //                     ['time' => '1PM–12AM', 'price' => 800]
    //                 ]
    //             ],
    //             'With Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 1000]],
    //                 'Tuesday–Saturday' => [
    //                     ['time' => '8:30AM–4:30PM', 'price' => 1000],
    //                     ['time' => '7:00PM–12:00AM', 'price' => 1500]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AM–10AM', 'price' => 1000],
    //                     ['time' => '1PM–12AM', 'price' => 1500]
    //                 ]
    //             ]
    //         ]
    //     ];

    //     // 🔹 Read JSON body
    //     $requestedDate  = $this->request->getGet('date');
    //     $requestedCourt = $this->request->getGet('court');
    //     $rawBody = $this->request->getBody();
    //     if (empty($rawBody)) {
    //         return $this->respond(['status'=>false,'message'=>'Request body is empty','data'=>[]], 400);
    //     }
    
    //     $input = json_decode($rawBody, true);
    //     if (json_last_error() !== JSON_ERROR_NONE) {
    //         return $this->respond(['status'=>false,'message'=>'Invalid JSON: '.json_last_error_msg(),'data'=>[]], 400);
    //     }
    
    //     $requestedDate  = $input['date'] ?? null;
    //     $requestedCourt = $input['court'] ?? null;
    
    //     // Validate date
    //     $today          = date('Y-m-d');
    //     $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));
    
    //     if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
    //         return $this->respond(['status'=>false,'message'=>'Please provide a valid date (YYYY-MM-DD)','data'=>[]], 400);
    //     }
    //     if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
    //         return $this->respond(['status'=>false,'message'=>'Date out of allowed range','data'=>[]], 400);
    //     }
    
    //     if ($requestedCourt && !isset($courts[$requestedCourt])) {
    //         return $this->respond(['status'=>false,'message'=>'Invalid court name','data'=>[]], 400);
    //     }
    
    //     $dayName = date('l', strtotime($requestedDate));
    //     $dayType = $this->mapDayType($dayName);
    
    //     $result = [];
    //     foreach ($courts as $courtName => $courtConfig) {
    //         if ($requestedCourt && $requestedCourt !== $courtName) {
    //             continue;
    //         }
    
    //         $slots = $this->getSlotsForCourt($courtConfig, $dayName, $dayType);
    
    //         // Fetch booked slots
    //         $bookings = $bookingModel
    //             ->where('selected_date', $requestedDate)
    //             ->where('court_name', $courtName)
    //             ->findAll();
    
    //         $bookedSlots = [];
    //         foreach ($bookings as $b) {
    //             $bookedSlots = array_merge($bookedSlots, json_decode($b['slots'], true) ?: []);
    //         }
    
    //         // Filter available slots
    //         $availableSlots = array_filter($slots, fn($slot) => !in_array($slot['time'], $bookedSlots));
    
    //         $result[$courtName] = array_values($availableSlots);
    //     }
    
    //     $monthKey = substr($requestedDate, 0, 7);
    
    //     return $this->respond([
    //         'status'  => true,
    //         'message' => "Slots availability for $requestedDate" . ($requestedCourt ? " at $requestedCourt" : ''),
    //         'data'    => [
    //             $monthKey => [
    //                 $requestedDate => $result
    //             ]
    //         ]
    //     ]);
    // }
}







// <php

// namespace App\Controllers;

// use CodeIgniter\RESTful\ResourceController;
// use App\Models\BookingModel;

// class Fetchslots extends ResourceController
// {
//     public function index()
//     {
//         $bookingModel = new BookingModel();

//         // 🏸 Court slot price configurations
//         $courts = [
//             'Badminton Court 1' => $this->getBadmintonCourtConfig(),
//             'Badminton Court 2' => $this->getBadmintonCourtConfig(),
//             'Badminton Court 3' => $this->getBadmintonCourtConfig(),
//             'Badminton Court 4' => $this->getBadmintonCourtConfig(),
//             'Pickle Ball (Indoor)' => $this->getPickleBallConfig(),
//             'BasketBall Court' => $this->getBasketBallConfig(),
//             'Cricket Nets' => $this->getCricketNetConfig()
//         ];

//         $today = date('Y-m-d');
//         $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));

//         $requestedDate  = $this->request->getGet('date');
//         $requestedCourt = $this->request->getGet('court');

//         // 🧾 Validate request
//         if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
//             return $this->respond(['status' => false, 'message' => 'Please provide a valid date parameter (YYYY-MM-DD)', 'data' => []], 400);
//         }

//         if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
//             return $this->respond(['status' => false, 'message' => 'Date out of allowed range', 'data' => []], 400);
//         }

//         if ($requestedCourt && !isset($courts[$requestedCourt])) {
//             return $this->respond(['status' => false, 'message' => 'Invalid court name', 'data' => []], 400);
//         }

//         $dayName = date('l', strtotime($requestedDate));
//         $dayType = $this->mapDayType($dayName);

//         $result = [];

//         foreach ($courts as $courtName => $courtConfig) {
//             if ($requestedCourt && $requestedCourt !== $courtName) {
//                 continue;
//             }

//             // 🎾 Generate slots
//             $slots = $this->getSlotsForCourt($courtConfig, $dayName, $dayType);

//             // 🔍 Fetch booked slots from DB
//             $bookings = $bookingModel
//                 ->where('selected_date', $requestedDate)
//                 ->where('court_name', $courtName)
//                 ->findAll();

//             $bookedSlots = array_column($bookings, 'slot');

//             // ✅ Attach booking status
//             $availableSlots = [];
//             foreach ($slots as $slot) {
//                 $isBooked = $this->isSlotBooked($slot['time'], $bookedSlots);
//                 $availableSlots[] = [
//                     'time'   => $slot['time'],
//                     'price'  => $slot['price'],
//                     'type'   => $slot['type'],
//                     'status' => $isBooked ? false : true
//                 ];
//             }

//             $result[$courtName] = $availableSlots;
//         }

//         $monthKey = substr($requestedDate, 0, 7);

//         return $this->respond([
//             'status'  => true,
//             'message' => "Slots availability for $requestedDate" . ($requestedCourt ? " at $requestedCourt" : ''),
//             'data'    => [
//                 $monthKey => [
//                     $requestedDate => $result
//                 ]
//             ]
//         ]);
//     }

//     // 🗓️ Map day names to config keys
//     private function mapDayType($day)
//     {
//         switch ($day) {
//             case 'Monday':
//             case 'Tuesday':
//             case 'Wednesday':
//             case 'Thursday':
//             case 'Friday':
//                 return ['Mon–Fri', 'Monday to Friday', 'Tuesday–Saturday', $day];
//             case 'Saturday':
//                 return ['Sat', 'Saturday'];
//             case 'Sunday':
//                 return ['Sun', 'Sunday'];
//             default:
//                 return [$day];
//         }
//     }

//     // 🕒 Generate slots based on court config
//     private function getSlotsForCourt($courtConfig, $dayName, $dayType)
//     {
//         $slots = [];
//         $dayTypes = is_array($dayType) ? $dayType : [$dayType];

//         foreach ($courtConfig as $category => $rules) {
//             if ($this->isDayMapping($category)) {
//                 $rules = [$category => $rules];
//                 $category = 'General';
//             }

//             foreach ($rules as $ruleDay => $times) {
//                 if (in_array($ruleDay, $dayTypes)) {
//                     foreach ($times as $t) {
//                         $expanded = $this->expandTimeSlots($t['time'], $t['price'], $category);
//                         $slots = array_merge($slots, $expanded);
//                     }
//                 }
//             }
//         }
//         return $slots;
//     }

//     // ⏱️ Expand a time range (e.g., 6AM–9AM) into hourly slots
//     private function expandTimeSlots(string $timeRange, int $price, string $category): array
//     {
//         $slots = [];

//         // All Day = 6AM–12AM
//         if (stripos($timeRange, 'all day') !== false) {
//             $timeRange = '6AM-12AM';
//         }

//         // Normalize
//         $timeRange = str_replace(['–', '—'], '-', $timeRange);
//         $parts = explode('-', $timeRange);

//         if (count($parts) !== 2) {
//             return [[
//                 'time' => strtoupper($timeRange),
//                 'price' => $price,
//                 'type'  => $category
//             ]];
//         }

//         [$start, $end] = $parts;

//         $startTime = date_create_from_format('g:ia', strtolower(trim($start))) ?: date_create_from_format('ga', strtolower(trim($start)));
//         $endTime   = date_create_from_format('g:ia', strtolower(trim($end))) ?: date_create_from_format('ga', strtolower(trim($end)));

//         if (!$startTime || !$endTime) {
//             return [[
//                 'time' => strtoupper($timeRange),
//                 'price' => $price,
//                 'type'  => $category
//             ]];
//         }

//         if ($endTime <= $startTime) {
//             $endTime->modify('+1 day');
//         }

//         while ($startTime < $endTime) {
//             $slotStart = $startTime->format('g:iA');
//             $startTime->modify('+1 hour');
//             if ($startTime > $endTime) break;
//             $slotEnd = $startTime->format('g:iA');

//             $slots[] = [
//                 'time'  => strtoupper($slotStart . ' - ' . $slotEnd),
//                 'price' => $price,
//                 'type'  => $category
//             ];
//         }

//         return $slots;
//     }

//     // 🧩 Normalize and check if slot is booked
//     private function isSlotBooked($slotTime, $bookedSlots)
//     {
//         $normalizedSlot = strtolower(str_replace([' ', 'to'], ['', '-'], $slotTime));

//         foreach ($bookedSlots as $booked) {
//             $normalizedBooked = strtolower(str_replace([' ', 'to'], ['', '-'], $booked));
//             if ($normalizedBooked === $normalizedSlot) {
//                 return true;
//             }
//         }
//         return false;
//     }

//     // 🔑 Detect if a key is a day mapping
//     private function isDayMapping($key)
//     {
//         $days = [
//             'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun',
//             'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday',
//             'Mon–Fri', 'Monday to Friday'
//         ];
//         foreach ($days as $d) {
//             if (stripos($key, $d) !== false) {
//                 return true;
//             }
//         }
//         return false;
//     }

//     // 🎯 Common Configurations (to reduce repetition)
//     private function getBadmintonCourtConfig()
//     {
//         return [
//             'Happy Hours' => [
//                 'Mon–Fri' => [
//                     ['time' => '9AM–5PM', 'price' => 200],
//                     ['time' => '10PM–12AM', 'price' => 200]
//                 ],
//                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
//                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
//             ],
//             'Prime Hours' => [
//                 'Mon–Fri' => [
//                     ['time' => '6AM–9AM', 'price' => 300],
//                     ['time' => '5PM–10PM', 'price' => 300]
//                 ],
//                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
//                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
//             ]
//         ];
//     }

//     private function getPickleBallConfig()
//     {
//         return [
//             'Happy Hours' => [
//                 'Mon–Fri' => [
//                     ['time' => '9AM–5PM', 'price' => 400],
//                     ['time' => '10PM–12AM', 'price' => 400]
//                 ],
//                 'Sat' => [['time' => '10AM–11PM', 'price' => 400]],
//                 'Sun' => [['time' => '12PM–11PM', 'price' => 400]]
//             ],
//             'Prime Hours' => [
//                 'Mon–Fri' => [
//                     ['time' => '6AM–9AM', 'price' => 600],
//                     ['time' => '5PM–10PM', 'price' => 600]
//                 ],
//                 'Sat' => [['time' => '6AM–10AM', 'price' => 600]],
//                 'Sun' => [['time' => '6AM–12PM', 'price' => 600]]
//             ]
//         ];
//     }

//     private function getBasketBallConfig()
//     {
//         return [
//             'Monday to Friday' => [
//                 ['time' => '6:00 AM – 7:00 AM', 'price' => 750],
//                 ['time' => '8:00 AM – 5:00 PM', 'price' => 1200],
//                 ['time' => '10:00 PM – 12:00 AM', 'price' => 1200]
//             ],
//             'Saturday' => [
//                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
//                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
//                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
//             ],
//             'Sunday' => [
//                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
//                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
//                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
//             ]
//         ];
//     }

//     private function getCricketNetConfig()
//     {
//         return [
//             'Without Bowling Machine' => [
//                 'Monday' => [['time' => 'All Day', 'price' => 500]],
//                 'Tuesday–Saturday' => [
//                     ['time' => '8:30AM–4:30PM', 'price' => 500],
//                     ['time' => '7:00PM–12:00AM', 'price' => 800]
//                 ],
//                 'Sunday' => [
//                     ['time' => '6AM–10AM', 'price' => 500],
//                     ['time' => '1PM–12AM', 'price' => 800]
//                 ]
//             ],
//             'With Bowling Machine' => [
//                 'Monday' => [['time' => 'All Day', 'price' => 1000]],
//                 'Tuesday–Saturday' => [
//                     ['time' => '8:30AM–4:30PM', 'price' => 1000],
//                     ['time' => '7:00PM–12:00AM', 'price' => 1500]
//                 ],
//                 'Sunday' => [
//                     ['time' => '6AM–10AM', 'price' => 1000],
//                     ['time' => '1PM–12AM', 'price' => 1500]
//                 ]
//             ]
//         ];
//     }
// }


// namespace App\Controllers;

// use CodeIgniter\RESTful\ResourceController;
// use App\Models\BookingModel;

// class Fetchslots extends ResourceController
// {
//     public function index()
//     {
//         $bookingModel = new BookingModel();

//         // Court slot prices
//         $courts = [
//             'Badminton Court 1' => [
//                 'Happy Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '9AM–5PM', 'price' => 200],
//                         ['time' => '10PM–12AM', 'price' => 200]
//                     ],
//                     'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
//                     'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
//                 ],
//                 'Prime Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '6AM–9AM', 'price' => 300],
//                         ['time' => '5PM–10PM', 'price' => 300]
//                     ],
//                     'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
//                     'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
//                 ]
//             ],
//             'Badminton Court 2' => [
//                 'Happy Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '9AM–5PM', 'price' => 200],
//                         ['time' => '10PM–12AM', 'price' => 200]
//                     ],
//                     'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
//                     'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
//                 ],
//                 'Prime Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '6AM–9AM', 'price' => 300],
//                         ['time' => '5PM–10PM', 'price' => 300]
//                     ],
//                     'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
//                     'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
//                 ]
//             ],
//             'Badminton Court 3' => [
//                 'Happy Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '9AM–5PM', 'price' => 200],
//                         ['time' => '10PM–12AM', 'price' => 200]
//                     ],
//                     'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
//                     'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
//                 ],
//                 'Prime Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '6AM–9AM', 'price' => 300],
//                         ['time' => '5PM–10PM', 'price' => 300]
//                     ],
//                     'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
//                     'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
//                 ]
//             ],
//             'Badminton Court 4' => [
//                 'Happy Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '9AM–5PM', 'price' => 200],
//                         ['time' => '10PM–12AM', 'price' => 200]
//                     ],
//                     'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
//                     'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
//                 ],
//                 'Prime Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '6AM–9AM', 'price' => 300],
//                         ['time' => '5PM–10PM', 'price' => 300]
//                     ],
//                     'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
//                     'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
//                 ]
//             ],
//             'Pickle Ball (Indoor)' => [
//                 'Happy Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '9AM–5PM', 'price' => 400],
//                         ['time' => '10PM–12AM', 'price' => 400]
//                     ],
//                     'Sat' => [['time' => '10AM–11PM', 'price' => 400]],
//                     'Sun' => [['time' => '12PM–11PM', 'price' => 400]]
//                 ],
//                 'Prime Hours' => [
//                     'Mon–Fri' => [
//                         ['time' => '6AM–9AM', 'price' => 600],
//                         ['time' => '5PM–10PM', 'price' => 600]
//                     ],
//                     'Sat' => [['time' => '6AM–10AM', 'price' => 600]],
//                     'Sun' => [['time' => '6AM–12PM', 'price' => 600]]
//                 ]
//             ],
//             'BasketBall Court' => [
//                 'Monday to Friday' => [
//                     ['time' => '6:00 AM – 7:00 AM', 'price' => 750],
//                     ['time' => '8:00 AM – 5:00 PM', 'price' => 1200],
//                     ['time' => '10:00 PM – 12:00 AM', 'price' => 1200]
//                 ],
//                 'Saturday' => [
//                     ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
//                     ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
//                     ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
//                 ],
//                 'Sunday' => [
//                     ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
//                     ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
//                     ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
//                 ]
//             ],
//             'Cricket Nets' => [
//                 'Without Bowling Machine' => [
//                     'Monday' => [['time' => 'All Day', 'price' => 500]],
//                     'Tuesday–Saturday' => [
//                         ['time' => '8:30AM–4:30PM', 'price' => 500],
//                         ['time' => '7:00PM–12:00AM', 'price' => 800]
//                     ],
//                     'Sunday' => [
//                         ['time' => '6AM–10AM', 'price' => 500],
//                         ['time' => '1PM–12AM', 'price' => 800]
//                     ]
//                 ],
//                 'With Bowling Machine' => [
//                     'Monday' => [['time' => 'All Day', 'price' => 1000]],
//                     'Tuesday–Saturday' => [
//                         ['time' => '8:30AM–4:30PM', 'price' => 1000],
//                         ['time' => '7:00PM–12:00AM', 'price' => 1500]
//                     ],
//                     'Sunday' => [
//                         ['time' => '6AM–10AM', 'price' => 1000],
//                         ['time' => '1PM–12AM', 'price' => 1500]
//                     ]
//                 ]
//             ]
//         ];

//         $today          = date('Y-m-d');
//         $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));

//         $requestedDate  = $this->request->getGet('date');
//         $requestedCourt = $this->request->getGet('court');

//         if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
//             return $this->respond(['status'=>false,'message'=>'Please provide a valid date parameter (YYYY-MM-DD)','data'=>[]],400);
//         }
//         if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
//             return $this->respond(['status'=>false,'message'=>'Date out of allowed range','data'=>[]],400);
//         }
//         if ($requestedCourt && !isset($courts[$requestedCourt])) {
//             return $this->respond(['status'=>false,'message'=>'Invalid court name','data'=>[]],400);
//         }

//         $dayName = date('l', strtotime($requestedDate));
//         $dayType = $this->mapDayType($dayName);

//         $result = [];
//         foreach ($courts as $courtName => $courtConfig) {
//             if ($requestedCourt && $requestedCourt !== $courtName) {
//                 continue;
//             }

//             $slots = $this->getSlotsForCourt($courtConfig, $dayName, $dayType);

//             $bookings = $bookingModel
//                 ->where('selected_date', $requestedDate)
//                 ->where('court_name', $courtName)
//                 ->findAll();
//             $bookedSlots = array_column($bookings, 'slot');

//             // $availableSlots = array_filter($slots, fn($slot) => !in_array($slot['time'], $bookedSlots));
//             $availableSlots = array_filter($slots, function($slot) use ($bookedSlots, $courtName) {
//                 return empty($bookedSlots[$courtName][$slot['time']]);
//             });


//             $result[$courtName] = array_values($availableSlots);
//         }

//         $monthKey = substr($requestedDate, 0, 7);

//         return $this->respond([
//             'status'  => true,
//             'message' => "Slots availability for $requestedDate" . ($requestedCourt ? " at $requestedCourt" : ''),
//             'data'    => [
//                 $monthKey => [
//                     $requestedDate => $result
//                 ]
//             ]
//         ]);
//     }

//     private function mapDayType($day)
//     {
//         switch ($day) {
//             case 'Monday':
//             case 'Tuesday':
//             case 'Wednesday':
//             case 'Thursday':
//             case 'Friday':
//                 return ['Mon–Fri', 'Monday to Friday','Tuesday–Saturday', $day];
//             case 'Saturday':
//                 return ['Sat', 'Saturday'];
//             case 'Sunday':
//                 return ['Sun', 'Sunday'];
//             default:
//                 return [$day];
//         }
//     }

//     private function getSlotsForCourt($courtConfig, $dayName, $dayType)
//     {
//         $slots = [];
//         $dayTypes = is_array($dayType) ? $dayType : [$dayType];

//         foreach ($courtConfig as $category => $rules) {
//             if ($this->isDayMapping($category)) {
//                 $rules = [$category => $rules];
//                 $category = 'General';
//             }

//             foreach ($rules as $ruleDay => $times) {
//                 if (in_array($ruleDay, $dayTypes)) {
//                     foreach ($times as $t) {
//                         $expanded = $this->expandTimeSlots($t['time'], $t['price'], $category);
//                         $slots = array_merge($slots, $expanded);
//                     }
//                 }
//             }
//         }
//         return $slots;
//     }

//     private function expandTimeSlots(string $timeRange, int $price, string $category): array
//     {
//         $slots = [];

//         // Special case: All Day → 6AM–12AM
//         if (stripos($timeRange, 'all day') !== false) {
//             $timeRange = '6AM-12AM';
//         }

//         // Normalize dashes
//         $timeRange = str_replace(['–', '—'], '-', $timeRange);
//         $parts = explode('-', $timeRange);

//         if (count($parts) !== 2) {
//             return [[
//                 'time' => strtoupper($timeRange),
//                 'price' => $price,
//                 'type'  => $category
//             ]];
//         }

//         [$start, $end] = $parts;

//         $startTime = date_create_from_format('g:ia', strtolower(trim($start))) ?: date_create_from_format('ga', strtolower(trim($start)));
//         $endTime   = date_create_from_format('g:ia', strtolower(trim($end))) ?: date_create_from_format('ga', strtolower(trim($end)));

//         if (!$startTime || !$endTime) {
//             return [[
//                 'time' => strtoupper($timeRange),
//                 'price' => $price,
//                 'type'  => $category
//             ]];
//         }

//         if ($endTime <= $startTime) {
//             $endTime->modify('+1 day');
//         }

//         while ($startTime < $endTime) {
//             $slotStart = $startTime->format('g:iA');
//             $startTime->modify('+1 hour');
//             if ($startTime > $endTime) break;
//             $slotEnd = $startTime->format('g:iA');

//             $slots[] = [
//                 'time'  => strtoupper($slotStart . ' - ' . $slotEnd),
//                 'price' => $price,
//                 'type'  => $category
//             ];
//         }

//         return $slots;
//     }

//     private function isDayMapping($key)
//     {
//         $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun',
//                  'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday',
//                  'Mon–Fri','Monday to Friday'];
//         foreach ($days as $d) {
//             if (stripos($key, $d) !== false) {
//                 return true;
//             }
//         }
//         return false;
//     }

// }
    // public function index__()
    // {
        
    //     $bookingModel = new BookingModel();


    //     // Court slot prices (simplified version - same as in your view)
    //      $courts = [
    //         'Badminton Court 1' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 2' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 3' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 4' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Pickle Ball (Indoor)' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 400],
    //                     ['time' => '10PM–12AM', 'price' => 400]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 400]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 400]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 600],
    //                     ['time' => '5PM–10PM', 'price' => 600]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 600]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 600]]
    //             ]
    //         ],
    //         'BasketBall Court' => [
    //             'Monday to Friday' => [
    //                 ['time' => '6:00 AM – 7:00 AM', 'price' => 750],
    //                 ['time' => '8:00 AM – 5:00 PM', 'price' => 1200],
    //                 ['time' => '10:00 PM – 12:00 AM', 'price' => 1200]
    //             ],
    //             'Saturday' => [
    //                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
    //             ],
    //             'Sunday' => [
    //                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
    //             ]
    //         ],
    //         'Cricket Nets' => [
    //             'Without Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 500]],
    //                 'Tuesday–Saturday' => [
    //                     ['time' => '8:30AM–4:30PM', 'price' => 500],
    //                     ['time' => '7:00PM–12:00AM', 'price' => 800]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AM–10AM', 'price' => 500],
    //                     ['time' => '1PM–12AM', 'price' => 800]
    //                 ]
    //             ],
    //             'With Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 1000]],
    //                 'Tuesday–Saturday' => [
    //                     ['time' => '8:30AM–4:30PM', 'price' => 1000],
    //                     ['time' => '7:00PM–12:00AM', 'price' => 1500]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AM–10AM', 'price' => 1000],
    //                     ['time' => '1PM–12AM', 'price' => 1500]
    //                 ]
    //             ]
    //         ]
    //     ];

    //     $today = date('Y-m-d');
    //     $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));

    //     $requestedDate = $this->request->getGet('date');
    //     $requestedCourt = $this->request->getGet('court'); // optional court filter

    //     // Validate date
    //     if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
    //         return $this->respond([
    //             'status' => false,
    //             'message' => 'Please provide a valid date parameter (YYYY-MM-DD)',
    //             'data' => []
    //         ], 400);
    //     }

    //     if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
    //         return $this->respond([
    //             'status' => false,
    //             'message' => 'Date out of allowed range',
    //             'data' => []
    //         ], 400);
    //     }

    //     // Fetch booked slots for that date
    //     $builder = $bookingModel->where('selected_date', $requestedDate);
    //     if ($requestedCourt) {
    //         $builder->where('court_name', $requestedCourt);
    //     }
    //     $bookings = $builder->findAll();

    //     $bookedSlots = [];
    //     foreach ($bookings as $booking) {
    //         $bookedSlots[] = $booking['slot'];
    //     }

    //     // Remaining available slots
    //     $availableSlots = array_diff($allSlots, $bookedSlots);

    //     $monthKey = substr($requestedDate, 0, 7);

    //     $responseData = [
    //         $monthKey => [
    //             $requestedDate => [
    //                 $requestedCourt ?: 'any' => array_values($availableSlots)
    //             ]
    //         ]
    //     ];

    //     return $this->respond([
    //         'status' => true,
    //         'message' => 'Slots availability for ' . $requestedDate,
    //         'data' => $responseData
    //     ]);
    // }
    
  