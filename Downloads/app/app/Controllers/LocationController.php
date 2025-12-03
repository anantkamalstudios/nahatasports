<?php

namespace App\Controllers;

use App\Models\LocationModel;

class LocationController extends BaseController
{
    public function index()
    {
        $locationModel = new LocationModel();

        // Get all locations (active and inactive)
        $locations = $locationModel->findAll();

        // Pass locations to the view
        return view('cms/locations_view', ['locations' => $locations]);
    }

    public function toggleLocationStatus($id)
    {
        $locationModel = new LocationModel();
        $location = $locationModel->find($id);

        // Toggle location status
        if ($location) {
            $newStatus = ($location['status'] === 'active') ? 'inactive' : 'active';
            $locationModel->update($id, ['status' => $newStatus]);

            // Return a JSON response
            return $this->response->setJSON([
                'success' => true,
                'status' => $newStatus
            ]);
        }

        // Return error response if location not found
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Location not found'
        ]);
    }

    // API to fetch all locations
    public function getLocationsApi()
    {
        $locationModel = new LocationModel();

        // Fetch all locations (active and inactive)
        $locations = $locationModel->findAll();

        // Return the data as JSON
        return $this->response->setJSON($locations);
    }
    
    
    public function addLocation()
    {
        $locationModel = new LocationModel();

        // Get the location name from the form
        $name = $this->request->getPost('name');

        // Insert the new location
        $locationModel->insert(['name' => $name, 'status' => 'active']);

        return redirect()->to('/locations');
    }

    public function editLocation()
    {
        $locationModel = new LocationModel();

        // Get the location data from the form
        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');

        // Update the location
        $locationModel->update($id, ['name' => $name]);

        return redirect()->to('/locations');
    }
    
    public function deleteLocation($id)
    {
        $locationModel = new LocationModel();

        // Check if location exists
        if ($locationModel->find($id)) {
            // Delete the location
            $locationModel->delete($id);

            // Return a JSON response
            return $this->response->setJSON([
                'success' => true
            ]);
        }

        // Return error response if location not found
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Location not found'
        ]);
    }
}
