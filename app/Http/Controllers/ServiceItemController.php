<?php

namespace App\Http\Controllers;

use App\Models\ServiceItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(ServiceItem::orderBy('id')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $item = ServiceItem::create([
            'name' => $validated['name'],
            'department' => $validated['department'],
            'price' => $validated['price'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json($item, 201);
    }

    public function update(Request $request, ServiceItem $serviceItem): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'department' => ['sometimes', 'required', 'string', 'max:100'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $serviceItem->fill($validated);
        $serviceItem->save();

        return response()->json($serviceItem);
    }

    public function destroy(ServiceItem $serviceItem): JsonResponse
    {
        $serviceItem->delete();

        return response()->json(['message' => 'تم حذف الصنف بنجاح.']);
    }
}
