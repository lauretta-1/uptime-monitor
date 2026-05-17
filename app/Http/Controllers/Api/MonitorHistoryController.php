<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CheckResultResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MonitorHistoryController extends Controller
{
    public function index(Request $request, int $id): JsonResponse
    {
        $monitor = $request->user()->monitors()->find($id);

        if ($monitor === null) {
            return response()->json(['message' => 'Monitor not found.'], 404);
        }

        $perPage = min((int) $request->query('per_page', 15), 100);

        $paginated = $monitor->checkResults()
            ->orderByDesc('checked_at')
            ->paginate($perPage);

        $resource = CheckResultResource::collection($paginated)
            ->response()
            ->getData(true);

        return response()->json([
            'data' => $resource['data'],
            'meta' => [
                'current_page' => $resource['meta']['current_page'],
                'per_page'     => $resource['meta']['per_page'],
                'total'        => $resource['meta']['total'],
            ],
        ]);
    }
}
