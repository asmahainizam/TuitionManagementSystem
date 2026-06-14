<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_name',
        'subject',
        'tutor_id',
        'day',
        'time_start',
        'time_end',
        'level',
        'meeting_link',
    ];

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function enrollments()
    {
        return $this->hasMany(\App\Models\Enrollment::class);
    }
}
