<?php

namespace App\Models;

use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $table      = 'locations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'status'];
    protected $useTimestamps = true;

    // Fetch only active locations
    public function getActiveLocations()
    {
        return $this->where('status', 'active')->findAll();
    }

    // Fetch a single location by name
    public function getLocationByName($name)
    {
        return $this->where('name', $name)->first();
    }
}
