<?php

namespace App\Controllers;

use App\Models\RoomModel;

class Rooms extends BaseController
{
    public function index()
    {
        $model = new RoomModel();
        $rooms = $model->findAll();
        
        $data = [
            'title' => 'All Rooms',
            'rooms' => $rooms
        ];
        
        return view('templates/header', $data)
             . view('rooms/index', $data)
             . view('templates/footer');
    }
    
    public function view($id = null)
    {
        $model = new RoomModel();
        $room = $model->find($id);
        
        if (!$room) {
            return redirect()->to('/rooms')->with('error', 'Room not found');
        }
        
        $data = [
            'title' => 'Room Details',
            'room' => $room
        ];
        
        return view('templates/header', $data)
             . view('rooms/view', $data)
             . view('templates/footer');
    }
    
    public function create()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Admin access only');
        }
        
        $data['title'] = 'Add Room';
        return view('templates/header', $data)
             . view('rooms/create')
             . view('templates/footer');
    }
    
    public function store()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Admin access only');
        }
        
        $model = new RoomModel();
        
        $data = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
            'price' => $this->request->getPost('price'),
            'capacity' => $this->request->getPost('capacity'),
            'status' => 'available'
        ];
        
        if ($model->save($data)) {
            return redirect()->to('/rooms')->with('message', 'Room added successfully!');
        }
        
        return redirect()->back()->with('error', 'Failed to add room');
    }
    
    public function edit($id = null)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Admin access only');
        }
        
        $model = new RoomModel();
        $room = $model->find($id);
        
        if (!$room) {
            return redirect()->to('/rooms')->with('error', 'Room not found');
        }
        
        $data = [
            'title' => 'Edit Room',
            'room' => $room
        ];
        
        return view('templates/header', $data)
             . view('rooms/edit', $data)
             . view('templates/footer');
    }
    
    public function update($id = null)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Admin access only');
        }
        
        $model = new RoomModel();
        
        $data = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
            'price' => $this->request->getPost('price'),
            'capacity' => $this->request->getPost('capacity')
        ];
        
        if ($model->update($id, $data)) {
            return redirect()->to('/rooms')->with('message', 'Room updated successfully!');
        }
        
        return redirect()->back()->with('error', 'Failed to update room');
    }
    
    public function delete($id = null)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Admin access only');
        }
        
        $model = new RoomModel();
        $room = $model->find($id);
        
        if ($room && $room['status'] == 'booked') {
            return redirect()->back()->with('error', 'Cannot delete a booked room');
        }
        
        if ($model->delete($id)) {
            return redirect()->to('/rooms')->with('message', 'Room deleted successfully!');
        }
        
        return redirect()->back()->with('error', 'Failed to delete room');
    }
    
    public function manage()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Admin access only');
        }
        
        $model = new RoomModel();
        $rooms = $model->findAll();
        
        $data = [
            'title' => 'Manage Rooms',
            'rooms' => $rooms
        ];
        
        return view('templates/header', $data)
             . view('rooms/manage', $data)
             . view('templates/footer');
    }
}