<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class RobotService
{
    protected string $baseUrl = 'http://127.0.0.1:9000';

    protected function log(string $action, ?array $response, array $payload = [])
    {
        DB::table('robot_logs')->insert([
            'action' => $action,
            'x' => $payload['x'] ?? null,
            'y' => $payload['y'] ?? null,
            'yaw' => $payload['yaw'] ?? null,
            'response' => $response ? json_encode($response) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function getStatus()
    {
        try {
            $res = Http::timeout(3)->get($this->baseUrl . '/status');

            if (!$res->ok()) {
                throw new \Exception('Robot returned error');
            }

            $data = $res->json();
            $this->log('status', $data);

            return [
                'success' => true,
                'action' => 'status',
                'data' => $data,
            ];
        } catch (\Throwable $e) {
            Log::error('[ROBOT STATUS ERROR]', ['msg' => $e->getMessage()]);

            return [
                'success' => false,
                'error' => 'Robot simulator unreachable',
            ];
        }
    }

    public function move(float $x, float $y, float $yaw)
    {
        try {
            $res = Http::post($this->baseUrl . '/move', compact('x', 'y', 'yaw'));

            $data = $res->json();
            $this->log('move', $data, compact('x', 'y', 'yaw'));

            return [
                'success' => true,
                'action' => 'move',
                'data' => $data,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => 'Failed to move robot',
            ];
        }
    }

    public function stop()
    {
        try {
            $res = Http::post($this->baseUrl . '/stop');
            $data = $res->json();

            $this->log('stop', $data);

            return [
                'success' => true,
                'action' => 'stop',
                'data' => $data,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => 'Failed to stop robot',
            ];
        }
    }

    public function reset()
    {
        try {
            $res = Http::post($this->baseUrl . '/reset');
            $data = $res->json();

            $this->log('reset', $data);

            return [
                'success' => true,
                'action' => 'reset',
                'data' => $data,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => 'Failed to reset robot',
            ];
        }
    }

    public function history()
    {
        return DB::table('robot_logs')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();
    }
}