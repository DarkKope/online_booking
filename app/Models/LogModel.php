<?php

namespace App\Models;

use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table = 'booking_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['booking_id', 'user_id', 'action', 'details'];
    
    public function addLog($booking_id, $action, $details = null)
    {
        $data = [
            'booking_id' => $booking_id,
            'user_id' => session()->get('id'),
            'action' => $action,
            'details' => $details
        ];
        
        return $this->insert($data);
    }
    
    public function getAllLogs()
    {
        return $this->select('booking_logs.*, users.name as user_name')
                    ->join('users', 'users.id = booking_logs.user_id')
                    ->orderBy('booking_logs.id', 'DESC')
                    ->findAll();
    }
}