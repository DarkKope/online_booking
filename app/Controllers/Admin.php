<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoomModel;
use App\Models\BookingModel;
use App\Models\LogModel;

class Admin extends BaseController
{
    public function __construct()
    {
        if (session()->get('role') != 'admin') {
            redirect()->to('/dashboard')->with('error', 'Admin access only')->send();
            exit();
        }
    }
    
    public function index()
{
    $roomModel = new RoomModel();
    $bookingModel = new BookingModel();
    $userModel = new UserModel();
    
    $data = [
        'title' => 'Admin Dashboard',
        'totalRooms' => $roomModel->countAll(),
        'availableRooms' => $roomModel->where('status', 'available')->countAllResults(),
        'totalBookings' => $bookingModel->countAll(),
        'totalUsers' => $userModel->countAll(),
        'users' => $userModel->findAll()
    ];
    
    return view('admin/dashboard', $data);
}
    
    public function dashboard()
    {
        return $this->index();
    }
    
    // ========== USER MANAGEMENT ==========
    public function users()
    {
        $userModel = new UserModel();
        $users = $userModel->findAll();
        
        $data = [
            'title' => 'Manage Users',
            'users' => $users
        ];
        
        return view('templates/header', $data)
             . view('admin/users', $data)
             . view('templates/footer');
    }
    
    public function deleteUser($id)
    {
        $userModel = new UserModel();
        
        if ($id == session()->get('id')) {
            return redirect()->back()->with('error', 'You cannot delete your own account');
        }
        
        $userModel->delete($id);
        return redirect()->to('/admin/users')->with('message', 'User deleted successfully');
    }
    
    // ========== ROOM MANAGEMENT ==========
    public function rooms()
    {
        $roomModel = new RoomModel();
        $rooms = $roomModel->findAll();
        
        $data = [
            'title' => 'Manage Rooms',
            'rooms' => $rooms
        ];
        
        return view('templates/header', $data)
             . view('admin/rooms', $data)
             . view('templates/footer');
    }
    
    public function createRoom()
    {
        $data = [
            'title' => 'Add New Room'
        ];
        
        return view('templates/header', $data)
             . view('admin/create_room', $data)
             . view('templates/footer');
    }
    
    public function storeRoom()
    {
        $roomModel = new RoomModel();
        
        $data = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
            'price' => $this->request->getPost('price'),
            'capacity' => $this->request->getPost('capacity'),
            'status' => 'available'
        ];
        
        if ($roomModel->save($data)) {
            return redirect()->to('/admin/rooms')->with('message', 'Room added successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to add room');
    }
    
    public function editRoom($id)
    {
        $roomModel = new RoomModel();
        $room = $roomModel->find($id);
        
        if (!$room) {
            return redirect()->to('/admin/rooms')->with('error', 'Room not found');
        }
        
        $data = [
            'title' => 'Edit Room',
            'room' => $room
        ];
        
        return view('templates/header', $data)
             . view('admin/edit_room', $data)
             . view('templates/footer');
    }
    
    public function updateRoom($id)
    {
        $roomModel = new RoomModel();
        
        $data = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
            'price' => $this->request->getPost('price'),
            'capacity' => $this->request->getPost('capacity')
        ];
        
        if ($roomModel->update($id, $data)) {
            return redirect()->to('/admin/rooms')->with('message', 'Room updated successfully');
        }
        
        return redirect()->back()->with('error', 'Failed to update room');
    }
    
    public function deleteRoom($id)
    {
        $roomModel = new RoomModel();
        $bookingModel = new BookingModel();
        
        $bookings = $bookingModel->where('room_id', $id)->first();
        if ($bookings) {
            return redirect()->back()->with('error', 'Cannot delete room with existing bookings');
        }
        
        $roomModel->delete($id);
        return redirect()->to('/admin/rooms')->with('message', 'Room deleted successfully');
    }
    
    // ========== BOOKING MANAGEMENT ==========
    public function bookings()
    {
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();
        
        $bookings = $bookingModel->select('room_bookings.*, rooms.name as room_name, users.name as user_name')
                                 ->join('rooms', 'rooms.id = room_bookings.room_id')
                                 ->join('users', 'users.id = room_bookings.user_id')
                                 ->orderBy('room_bookings.id', 'DESC')
                                 ->findAll();
        
        $data = [
            'title' => 'Manage Bookings',
            'bookings' => $bookings
        ];
        
        return view('templates/header', $data)
             . view('admin/bookings', $data)
             . view('templates/footer');
    }
    
    public function deleteBooking($id)
    {
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();
        
        $booking = $bookingModel->find($id);
        if ($booking) {
            $roomModel->update($booking['room_id'], ['status' => 'available']);
            $bookingModel->delete($id);
        }
        
        return redirect()->to('/admin/bookings')->with('message', 'Booking deleted successfully');
    }
    
    // ========== LOGS ==========
    public function logs()
    {
        $logModel = new LogModel();
        $logs = $logModel->getAllLogs();
        
        $data = [
            'title' => 'Booking Logs',
            'logs' => $logs
        ];
        
        return view('templates/header', $data)
             . view('admin/logs', $data)
             . view('templates/footer');
    }
    
    // ========== REPORTS ==========
    public function reports()
    {
        $roomModel = new RoomModel();
        $bookingModel = new BookingModel();
        $userModel = new UserModel();
        
        $data = [
            'title' => 'Reports',
            'totalRooms' => $roomModel->countAll(),
            'availableRooms' => $roomModel->where('status', 'available')->countAllResults(),
            'bookedRooms' => $roomModel->where('status', 'booked')->countAllResults(),
            'totalUsers' => $userModel->countAll(),
            'totalBookings' => $bookingModel->countAll(),
            'totalRevenue' => $bookingModel->selectSum('total_price')->first()['total_price'] ?? 0,
        ];
        
        return view('templates/header', $data)
             . view('admin/reports', $data)
             . view('templates/footer');
    }
}