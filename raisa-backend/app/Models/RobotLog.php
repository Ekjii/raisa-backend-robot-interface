<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RobotLog extends Model
{
    protected $fillable = [
        'action',
        'x',
        'y',
        'yaw',
        'response',
    ];
}