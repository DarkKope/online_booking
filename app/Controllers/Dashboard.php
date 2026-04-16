<?php

namespace App\Controllers;

use App\Models\RoomModel;
use App\Models\BookingModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $roomModel = new RoomModel();
        $bookingModel = new BookingModel();
        
        // Count total bookings from the database
        $totalBookings = $bookingModel->countAll();
        
        $data = [
            'title' => 'Dashboard',
            'totalRooms' => $roomModel->countAll(),
            'availableRooms' => $roomModel->where('status', 'available')->countAllResults(),
            'totalBookings' => $totalBookings  // This will show the actual count
        ];
        
        return view('templates/header', $data)
             . view('dashboard/index', $data)
             . view('templates/footer');
    }
}