<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlockedSlotsModel;

class BlockSlotController extends BaseController
{
    
    public function index()
    {
        return view('admin/block_slots'); 
    }

   
    public function blockSlotApi()
    {
        $data = $this->request->getJSON(true);

        if (!$data['date'] || !$data['court_name'] || !$data['slot_time']) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'date, court_name, slot_time required'
            ]);
        }

        $model = new BlockedSlotsModel();

        $model->insert([
            'date'       => $data['date'],
            'court_name' => $data['court_name'],
            'slot_time'  => $data['slot_time'],
            'reason'     => $data['reason'] ?? '',
            'created_by' => session()->get('admin_id') ?? null
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Slot blocked successfully'
        ]);
    }


    public function unblockSlotApi()
    {
        $data = $this->request->getJSON(true);

        if (!$data['court_name'] || !$data['date'] || !$data['slot_time']) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid request'
            ]);
        }

        $model = new BlockedSlotsModel();

        $model
            ->where('court_name', $data['court_name'])
            ->where('date', $data['date'])
            ->where('slot_time', $data['slot_time'])
            ->delete();

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Slot unblocked'
        ]);
    }

    public function listBlockedApi()
    {
        $date = $this->request->getGet('date');

        $model = new BlockedSlotsModel();
        $slots = $model->where('date', $date)->findAll();

        return $this->response->setJSON([
            'status' => true,
            'date' => $date,
            'blocks' => $slots
        ]);
    }
}
