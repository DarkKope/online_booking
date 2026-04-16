<?php

namespace App\Controllers;

use App\Models\RoomModel;
use App\Models\BookingModel;

class Bookings extends BaseController
{
    public function index()
{
    $bookingModel = new BookingModel();
    $roomModel = new RoomModel();
    
    $userId = session()->get('id');
    
    // For admin - show all bookings with user details
    if (session()->get('role') == 'admin') {
        $bookings = $bookingModel->select('room_bookings.*, rooms.name as room_name, users.name as guest_name, users.email as guest_email')
                                 ->join('rooms', 'rooms.id = room_bookings.room_id')
                                 ->join('users', 'users.id = room_bookings.user_id')
                                 ->orderBy('room_bookings.check_in', 'DESC')  // Added table alias
                                 ->findAll();
    } else {
        // For customers - show only their bookings
        $bookings = $bookingModel->select('room_bookings.*, rooms.name as room_name')
                                 ->join('rooms', 'rooms.id = room_bookings.room_id')
                                 ->where('room_bookings.user_id', $userId)
                                 ->where('room_bookings.status', 'confirmed')  // Added table alias
                                 ->orderBy('room_bookings.check_in', 'DESC')  // Added table alias
                                 ->findAll();
    }
    
    $data = [
        'title' => 'Total Bookings',
        'bookings' => $bookings
    ];
    
    return view('templates/header', $data)
         . view('bookings/index', $data)
         . view('templates/footer');
}
    
    public function create($room_id)
    {
        $roomModel = new RoomModel();
        $bookingModel = new BookingModel();
        
        $room = $roomModel->find($room_id);
        
        if (!$room) {
            return redirect()->to('/rooms')->with('error', 'Room not found');
        }
        
        $existingBookings = $bookingModel->where('room_id', $room_id)
                                         ->where('status', 'confirmed')
                                         ->findAll();
        
        $data = [
            'title' => 'Book Now',
            'room' => $room,
            'existingBookings' => $existingBookings
        ];
        
        return view('templates/header', $data)
             . view('bookings/create', $data)
             . view('templates/footer');
    }
    
    public function store()
    {
        $roomModel = new RoomModel();
        $bookingModel = new BookingModel();
        
        $room_id = $this->request->getPost('room_id');
        $check_in = $this->request->getPost('check_in');
        $check_out = $this->request->getPost('check_out');
        $guests = $this->request->getPost('guests');
        
        $today = date('Y-m-d');
        if ($check_in < $today) {
            return redirect()->back()->with('error', 'Check-in date cannot be in the past');
        }
        
        if ($check_in >= $check_out) {
            return redirect()->back()->with('error', 'Check-out date must be after check-in date');
        }
        
        $existing = $bookingModel->where('room_id', $room_id)
                                 ->where('status', 'confirmed')
                                 ->where('check_in <', $check_out)
                                 ->where('check_out >', $check_in)
                                 ->first();
        
        if ($existing) {
            return redirect()->back()->with('error', 'Room is already booked for these dates!');
        }
        
        $room = $roomModel->find($room_id);
        
        if ($guests > $room['capacity']) {
            return redirect()->back()->with('error', 'Maximum capacity is ' . $room['capacity'] . ' persons');
        }
        
        $date1 = new \DateTime($check_in);
        $date2 = new \DateTime($check_out);
        $days = $date1->diff($date2)->days;
        $total_price = $room['price'] * $days;
        
        $data = [
            'room_id' => $room_id,
            'user_id' => session()->get('id'),
            'check_in' => $check_in,
            'check_out' => $check_out,
            'guests' => $guests,
            'total_price' => $total_price,
            'status' => 'confirmed'
        ];
        
        if ($bookingModel->save($data)) {
            return redirect()->to('/bookings')->with('message', 'Booking confirmed! Total: ₱' . number_format($total_price));
        }
        
        return redirect()->back()->with('error', 'Failed to create booking');
    }
    
    public function cancel($id)
    {
        $bookingModel = new BookingModel();
        
        $booking = $bookingModel->find($id);
        
        if (!$booking) {
            return redirect()->to('/bookings')->with('error', 'Booking not found');
        }
        
        if ($booking['user_id'] != session()->get('id') && session()->get('role') != 'admin') {
            return redirect()->to('/bookings')->with('error', 'Unauthorized');
        }
        
        if ($booking['check_in'] < date('Y-m-d')) {
            return redirect()->to('/bookings')->with('error', 'Cannot cancel past bookings');
        }
        
        if ($bookingModel->delete($id)) {
            return redirect()->to('/bookings')->with('message', 'Booking cancelled successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to cancel booking');
    }
    
    // ADD THIS METHOD - Fixes the "checkAvailability" error
    public function checkAvailability()
    {
        $room_id = $this->request->getPost('room_id');
        $check_in = $this->request->getPost('check_in');
        $check_out = $this->request->getPost('check_out');
        
        $bookingModel = new BookingModel();
        
        $existing = $bookingModel->where('room_id', $room_id)
                                 ->where('status', 'confirmed')
                                 ->where('check_in <', $check_out)
                                 ->where('check_out >', $check_in)
                                 ->first();
        
        if ($existing) {
            return $this->response->setJSON([
                'available' => false, 
                'message' => 'Room is already booked for these dates'
            ]);
        }
        
        return $this->response->setJSON([
            'available' => true, 
            'message' => 'Room is available for these dates'
        ]);
    }
}