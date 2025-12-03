<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\SportModel;

class Sports extends ResourceController
{

    public function index()
    {
    $sportModel = new SportModel();
    $sports = $sportModel->findAll();

    $baseImageUrl = base_url('public/uploads/sports');
    $groupedData = [];

    // Allowed sports
    $allowedSports = ['Cricket', 'Badminton', 'Basket Ball', 'Basketball', 'Multipurpose Hall'];

    foreach ($sports as $sport) {
        $sportName = $sport['sport_name'] ?? '';
        
        // Only include if it's in allowed list
        if (in_array($sportName, $allowedSports)) {
            $ground = $sport['ground'] ?? 'Unknown';
            $groupedData[$ground][] = [
                'sport_name' => $sportName,
                'image'      => $baseImageUrl . '/' . ($sport['image'] ?? 'default.png'),
            ];
        }
    }

    return $this->respond([
        'status'  => true,
        'message' => 'Filtered sports fetched successfully',
        'data'    => $groupedData
    ]);
}

    
    // public function index()
    // {
    //         $sportModel = new SportModel();
    //         $sports = $sportModel->findAll();

    //         $baseImageUrl = base_url('public/uploads/sports');
    //         $groupedData = [];

    //         foreach ($sports as $sport) {
    //             $ground = $sport['ground'] ?? 'Unknown';
    //             $groupedData[$ground][] = [
    //                 'sport_name' => $sport['sport_name'] ?? '',
    //                 'image'      => $baseImageUrl . '/' . ($sport['image'] ?? 'default.png'),
    //             ];
    //         }

    //         return $this->respond([
    //             'status'  => true,
    //             'message' => 'All sports fetched successfully',
    //             'data'    => $groupedData
    //         ]);
    //     }
}
