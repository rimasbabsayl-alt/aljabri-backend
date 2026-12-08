<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceOrderController extends Controller
{
    private const SERVICE_TO_DEPARTMENT = [
        'cafe' => 'المقهى',
        'laundry' => 'المغسلة',
        'room_services' => 'خدمات الغرف',
        'room-service' => 'خدمات الغرف',
        'reception' => 'الاستقبال / الإدارة',
        'maintenance' => 'الصيانة',
    ];

    public function index(Request $request): JsonResponse
    {
        $query = ServiceOrder::query()->latest();

        $roomNumber = $request->input('room_number', $request->input('room'));
        if ($roomNumber !== null && $roomNumber !== '') {
            $query->where('room_number', (string) $roomNumber);
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'room_number' => ['required', 'string', 'max:50'],
            'service_type' => ['required', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:100'],
            'items' => ['nullable'],
            'total_price' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $department = $validated['department']
            ?? (self::SERVICE_TO_DEPARTMENT[$validated['service_type']] ?? $validated['service_type']);

        $order = ServiceOrder::create([
            'room_number' => (string) $validated['room_number'],
            'service_type' => $validated['service_type'],
            'department' => $department,
            'items' => $validated['items'] ?? null,
            'total_price' => $validated['total_price'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json($order, 201);
    }

    public function update(Request $request, ServiceOrder $serviceOrder): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        if (array_key_exists('status', $validated) && $validated['status'] !== null) {
            $serviceOrder->status = $validated['status'];
            $serviceOrder->completed_at = $validated['status'] === 'completed' ? now() : null;
        }

        if (array_key_exists('department', $validated)) {
            $serviceOrder->department = $validated['department'];
        }

        if (array_key_exists('notes', $validated)) {
            $serviceOrder->notes = $validated['notes'];
        }

        $serviceOrder->save();

        return response()->json($serviceOrder);
    }
}
