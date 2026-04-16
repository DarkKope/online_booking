<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table = 'rooms';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'type', 'price', 'capacity', 'status'
    ];

    
    // Check if room is available for specific dates
    public function isAvailable($room_id, $check_in, $check_out)
    {
        $bookingModel = new BookingModel();
        $existing = $bookingModel->where('room_id', $room_id)
                                 ->where('status', 'confirmed')
                                 ->where('check_in <', $check_out)
                                 ->where('check_out >', $check_in)
                                 ->first();
        
        return ($existing == null);
    }
    
    // Get all available rooms for specific dates
    public function getAvailableRooms($check_in, $check_out)
    {
        $allRooms = $this->findAll();
        $availableRooms = [];
        
        foreach ($allRooms as $room) {
            if ($this->isAvailable($room['id'], $check_in, $check_out)) {
                $availableRooms[] = $room;
            }
        }
        
        return $availableRooms;
    }
}