<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    private const DEVICE_TYPES = ['Laptop', 'Smartphone', 'PC Desktop', 'Tablet'];

    private const DAMAGE_CATEGORIES = [
        'Hardware - Screen',
        'Hardware - Battery/Power',
        'Software/OS',
        'Networking',
        'Physical Damage',
    ];

    public function index(): JsonResponse
    {
        $services = Service::orderBy('device_type')->orderBy('service_name')->get();

        return response()->json([
            'success' => true,
            'message' => 'Services retrieved successfully.',
            'data' => $services,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:255'],
            'device_type' => ['required', Rule::in(self::DEVICE_TYPES)],
            'damage_category' => ['required', Rule::in(self::DAMAGE_CATEGORIES)],
            'base_price' => ['required', 'numeric', 'min:0'],
            'estimated_duration' => ['nullable', 'string', 'max:255'],
        ]);

        $service = Service::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Service created successfully.',
            'data' => $service,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Service retrieved successfully.',
            'data' => $service,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found.',
            ], 404);
        }

        $validated = $request->validate([
            'service_name' => ['sometimes', 'string', 'max:255'],
            'device_type' => ['sometimes', Rule::in(self::DEVICE_TYPES)],
            'damage_category' => ['sometimes', Rule::in(self::DAMAGE_CATEGORIES)],
            'base_price' => ['sometimes', 'numeric', 'min:0'],
            'estimated_duration' => ['nullable', 'string', 'max:255'],
        ]);

        $service->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Service updated successfully.',
            'data' => $service,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found.',
            ], 404);
        }

        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully.',
        ], 200);
    }
}
