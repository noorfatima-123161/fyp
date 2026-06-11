<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $fillable = [
        'name', 'email', 'reason', 'message', 'status', 'admin_response', 'responded_at'
    ];

    protected $attributes = [
        'status' => 'open'
    ];
}
