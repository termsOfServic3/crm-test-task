<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Manager;
use Illuminate\Http\JsonResponse;

class ManagerController extends Controller
{
    public function leads(Manager $manager): JsonResponse
    {
        $leads = $manager->leads()
            ->withCount('calls')
            ->withSum('calls', 'duration')
            ->get()
            ->map(function ($lead) {
                return [
                    'id' => $lead->id,
                    'name' => $lead->name,
                    'status' => $lead->status,
                    'calls_count' => $lead->calls_count,
                    'total_call_duration' => $lead->calls_sum_duration ?? 0,
                ];
            });

        return response()->json($leads);
    }
}