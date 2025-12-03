<?php
namespace App\Models;

use CodeIgniter\Model;

class SportModel extends Model
{
    protected $table = 'sports';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'sport_name',
        'ground',
        'image',
        'allowed_member',
        'achivements',
        'complex_info',
    ];

    protected $useTimestamps = true;        
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
    protected $useSoftDeletes = true;        

    /**
     * Get allowed members count for a sport
     */
    public function getAllowedMembers($sportName)
    {
        $row = $this->where('sport_name', $sportName)->first();
        return $row ? (int)$row['allowed_member'] : 0;
    }

    /**
     * Get number of bookings for this sport on a specific date
     * Assumes you have a 'bookings' table with 'court_name' and 'booking_date'
     */
    public function getBookedCount($sportName, $date)
    {
        $builder = $this->db->table('bookings');
        $builder->where('court_name', $sportName);
        $builder->where('booking_date', $date);
        return $builder->countAllResults();
    }
}
