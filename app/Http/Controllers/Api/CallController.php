<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreCallRequest;
use App\Models\Lead;

class CallController extends Controller
{
    public function store(Lead $lead, StoreCallRequest $request): JsonResponse
    {
        $call = $lead->calls()->create($request->validated());

        return response()->json($call, 201);
    }
}
