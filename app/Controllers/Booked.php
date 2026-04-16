<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\RoomModel;

class Booked extends BaseController
{
    public function index()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $bookingModel = new BookingModel();
        
        // Get all currently booked rooms with user details
        $bookedRooms = $bookingModel->select('room_bookings.*, rooms.name as room_name, users.name as booked_by_name, users.email as booked_by_email')
                                    ->join('rooms', 'rooms.id = room_bookings.room_id')
                                    ->join('users', 'users.id = room_bookings.user_id')
                                    ->where('room_bookings.status', 'confirmed')
                                    ->where('room_bookings.check_out >=', date('Y-m-d'))
                                    ->orderBy('room_bookings.check_in', 'ASC')
                                    ->findAll();
        
        $data = [
            'title' => 'Currently Booked Rooms',
            'bookedRooms' => $bookedRooms,
            'totalBooked' => count($bookedRooms)
        ];
        
        return view('templates/header', $data)
             . view('booked/index', $data)
             . view('templates/footer');
    }
    
    public function details($id)
    {
        $bookingModel = new BookingModel();
        
        $booking = $bookingModel->select('room_bookings.*, rooms.name as room_name, rooms.type, rooms.price, rooms.capacity, users.name as booked_by_name, users.email as booked_by_email')
                                ->join('rooms', 'rooms.id = room_bookings.room_id')
                                ->join('users', 'users.id = room_bookings.user_id')
                                ->where('room_bookings.id', $id)
                                ->first();
        
        if (!$booking) {
            return redirect()->to('/booked')->with('error', 'Booking not found');
        }
        
        $data = [
            'title' => 'Booking Details',
            'booking' => $booking
        ];
        
        return view('templates/header', $data)
             . view('booked/details', $data)
             . view('templates/footer');
    }
}