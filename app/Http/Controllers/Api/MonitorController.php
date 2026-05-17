<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMonitorRequest;
use App\Http\Resources\MonitorResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MonitorController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $monitors = $request->user()->monitors()->withCount([
            'checkResults as total_checks',
            'checkResults as up_checks_count' => fn ($q) => $q->where('is_up', true),
        ])->get();

        return MonitorResource::collection($monitors);
    }

    public function store(StoreMonitorRequest $request): JsonResponse
    {
        $monitor = $request->user()->monitors()->create($request->validated());

        return (new MonitorResource($monitor))
            ->response()
            ->setStatusCode(201);
    }
}
