<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TechnicianController extends Controller
{
    public function index(): JsonResponse
    {
        $technicians = User::where('role', 'technician')
            ->select('id', 'name', 'email', 'phone', 'role', 'created_at', 'updated_at')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Technicians retrieved successfully.',
            'data' => $technicians,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $technician = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => 'technician',
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Technician created successfully.',
            'data' => $technician,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $technician = User::where('role', 'technician')
            ->select('id', 'name', 'email', 'phone', 'role', 'created_at', 'updated_at')
            ->find($id);

        if (!$technician) {
            return response()->json([
                'success' => false,
                'message' => 'Technician not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Technician retrieved successfully.',
            'data' => $technician,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $technician = User::where('role', 'technician')->find($id);

        if (!$technician) {
            return response()->json([
                'success' => false,
                'message' => 'Technician not found.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($technician->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['sometimes', 'string', 'min:6'],
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $technician->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Technician updated successfully.',
            'data' => $technician,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $technician = User::where('role', 'technician')->find($id);

        if (!$technician) {
            return response()->json([
                'success' => false,
                'message' => 'Technician not found.',
            ], 404);
        }

        $technician->delete();

        return response()->json([
            'success' => true,
            'message' => 'Technician deleted successfully.',
        ], 200);
    }
}
