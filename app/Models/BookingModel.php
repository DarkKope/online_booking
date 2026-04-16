<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'room_bookings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_id', 'user_id', 'check_in', 'check_out', 'guests', 'total_price', 'status'
    ];
    
    // Add this method to avoid ambiguity
    public function getBookingsWithDetails()
    {
        return $this->select('room_bookings.*, rooms.name as room_name, users.name as guest_name, users.email as guest_email')
                    ->join('rooms', 'rooms.id = room_bookings.room_id')
                    ->join('users', 'users.id = room_bookings.user_id')
                    ->orderBy('room_bookings.check_in', 'DESC')
                    ->findAll();
    }
    
    public function getUserBookings($userId)
    {
        return $this->select('room_bookings.*, rooms.name as room_name')
                    ->join('rooms', 'rooms.id = room_bookings.room_id')
                    ->where('room_bookings.user_id', $userId)
                    ->where('room_bookings.status', 'confirmed')
                    ->orderBy('room_bookings.check_in', 'DESC')
                    ->findAll();
    }
}