<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'payment_status',
    ];

    // Relationship to session
    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    // Relationship to user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function approveAll($studentId)
    {
        \App\Models\Enrollment::where('user_id', $studentId)
            ->where('payment_status', 'pending')
            ->update(['payment_status' => 'approved']);

        return redirect()->back()->with('success', 'All sessions approved for student.');
    }


}
