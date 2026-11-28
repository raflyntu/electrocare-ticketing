<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    private const DAMAGE_CATEGORIES = [
        'Hardware - Screen',
        'Hardware - Battery/Power',
        'Software/OS',
        'Networking',
        'Physical Damage',
    ];

    private const PRIORITIES = ['Low', 'Medium', 'High', 'Urgent'];

    private const STATUSES = [
        'Submitted',
        'In Diagnosis',
        'Waiting for Client Approval',
        'In Repair',
        'Cancelled',
        'Ready for Pickup',
        'Completed',
    ];

    private const PRIORITY_MULTIPLIERS = [
        'Low' => 1.00,
        'Medium' => 1.15,
        'High' => 1.30,
        'Urgent' => 1.50,
    ];

    public function index(Request $request): JsonResponse
    {
        $query = Ticket::with(['customer:id,name,email,phone', 'technician:id,name,email,phone', 'service:id,service_name,device_type,base_price'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->integer('customer_id'));
        }

        if ($request->filled('technician_id')) {
            $query->where('technician_id', $request->integer('technician_id'));
        }

        $tickets = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Tickets retrieved successfully.',
            'data' => $tickets,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:users,id'],
            'technician_id' => ['nullable', 'integer', 'exists:users,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'device_type' => ['required', 'string', 'max:255'],
            'brand_model' => ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'damage_category' => ['required', Rule::in(self::DAMAGE_CATEGORIES)],
            'problem_description' => ['required', 'string'],
            'priority' => ['sometimes', Rule::in(self::PRIORITIES)],
            'customer_notes' => ['nullable', 'string'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $priority = $validated['priority'] ?? 'Low';
        $multiplier = self::PRIORITY_MULTIPLIERS[$priority] ?? 1.00;
        $basePrice = (float) $service->base_price;
        $serviceFee = round($basePrice * $multiplier, 2);

        $ticket = Ticket::create([
            'ticket_code' => 'EC-' . strtoupper(Str::random(6)),
            'customer_id' => $validated['customer_id'],
            'technician_id' => $validated['technician_id'] ?? null,
            'service_id' => $validated['service_id'],
            'device_type' => $validated['device_type'],
            'brand_model' => $validated['brand_model'],
            'serial_number' => $validated['serial_number'] ?? null,
            'damage_category' => $validated['damage_category'],
            'problem_description' => $validated['problem_description'],
            'priority' => $priority,
            'status' => 'Submitted',
            'base_service_price' => $basePrice,
            'priority_multiplier' => $multiplier,
            'service_fee' => $serviceFee,
            'parts_cost' => 0,
            'total_cost' => $serviceFee,
            'customer_notes' => $validated['customer_notes'] ?? null,
        ]);

        $ticket->load(['customer:id,name,email,phone', 'technician:id,name,email,phone', 'service:id,service_name,device_type,base_price']);

        return response()->json([
            'success' => true,
            'message' => 'Ticket created successfully.',
            'data' => $ticket,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $ticket = Ticket::with(['customer:id,name,email,phone', 'technician:id,name,email,phone', 'service:id,service_name,device_type,base_price'])
            ->find($id);

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Ticket retrieved successfully.',
            'data' => $ticket,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found.',
            ], 404);
        }

        $validated = $request->validate([
            'technician_id' => ['nullable', 'integer', 'exists:users,id'],
            'service_id' => ['sometimes', 'integer', 'exists:services,id'],
            'device_type' => ['sometimes', 'string', 'max:255'],
            'brand_model' => ['sometimes', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'damage_category' => ['sometimes', Rule::in(self::DAMAGE_CATEGORIES)],
            'problem_description' => ['sometimes', 'string'],
            'priority' => ['sometimes', Rule::in(self::PRIORITIES)],
            'status' => ['sometimes', Rule::in(self::STATUSES)],
            'internal_notes' => ['nullable', 'string'],
            'customer_notes' => ['nullable', 'string'],
            'parts_list' => ['nullable', 'array'],
            'parts_detail' => ['nullable', 'string', 'max:255'],
            'parts_cost' => ['sometimes', 'numeric', 'min:0'],
            'warranty_period' => ['nullable', 'string', 'max:255'],
            'warranty_terms' => ['nullable', 'string'],
        ]);

        if (isset($validated['service_id'])) {
            $service = Service::findOrFail($validated['service_id']);
            $validated['base_service_price'] = (float) $service->base_price;
        }

        $priority = $validated['priority'] ?? $ticket->priority;
        $basePrice = $validated['base_service_price'] ?? (float) $ticket->base_service_price;
        $multiplier = self::PRIORITY_MULTIPLIERS[$priority] ?? (float) $ticket->priority_multiplier;
        $serviceFee = round($basePrice * $multiplier, 2);
        $partsCost = $validated['parts_cost'] ?? (float) $ticket->parts_cost;

        $validated['priority_multiplier'] = $multiplier;
        $validated['service_fee'] = $serviceFee;
        $validated['total_cost'] = round($serviceFee + $partsCost, 2);

        if (($validated['status'] ?? null) === 'Completed' && !$ticket->completed_at) {
            $validated['completed_at'] = now();
        }

        $ticket->update($validated);
        $ticket->load(['customer:id,name,email,phone', 'technician:id,name,email,phone', 'service:id,service_name,device_type,base_price']);

        return response()->json([
            'success' => true,
            'message' => 'Ticket updated successfully.',
            'data' => $ticket,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket not found.',
            ], 404);
        }

        $ticket->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ticket deleted successfully.',
        ], 200);
    }
}
