<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RobotService;
use App\Models\RobotLog;


class RobotController extends Controller
{
    protected $robot;

    public function __construct(RobotService $robot)
    {
        $this->robot = $robot;
    }

    public function status()
    {
        return $this->robot->getStatus();
    }

    public function move(Request $req)
    {
        $req->validate([
            'x' => 'required|numeric',
            'y' => 'required|numeric',
            'yaw' => 'required|numeric',
        ]);

        return $this->robot->move($req->x, $req->y, $req->yaw);
    }

    public function stop()
    {
        return $this->robot->stop();
    }

    public function reset()
    {
        return $this->robot->reset();
    }

    public function history()
    {
        return $this->robot->history();
    }
}