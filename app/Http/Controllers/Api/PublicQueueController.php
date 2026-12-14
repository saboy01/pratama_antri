<?php

namespace App\Http\Controllers\Api;

use App\Events\QueueUpdated;
use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicQueueController extends Controller
{
    public function locations(): JsonResponse
    {
        $locations = Location::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (Location $location) => [
                'id' => $location->id,
                'name' => $location->name,
                'description' => $location->description,
                'is_open' => $location->isOpen(),
                'is_queue_full' => $location->isQueueFull(),
            ]);

        return response()->json(['data' => $locations]);
    }

    public function createTicket(Request $request, Location $location): JsonResponse
    {
        if (!$location->is_active) {
            return response()->json(['message' => 'Lokasi tidak aktif.'], 404);
        }

        if (!$location->isOpen()) {
            return response()->json(['message' => 'Lokasi sedang tutup.'], 422);
        }

        if ($location->isQueueFull()) {
            return response()->json(['message' => 'Kuota antrian lokasi ini sudah penuh.'], 422);
        }

        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'service_category_id' => ['nullable', 'integer', 'exists:service_categories,id'],
        ]);

        $categoryId = $validated['service_category_id'] ?? null;
        if ($categoryId && !$location->serviceCategories()->whereKey($categoryId)->where('is_active', true)->exists()) {
            return response()->json(['message' => 'Jenis layanan tidak tersedia di lokasi ini.'], 422);
        }

        $ticket = Ticket::createTicket(
            $location,
            $validated['customer_name'] ?? null,
            $validated['customer_phone'] ?? null,
            $categoryId,
        );

        broadcast(new QueueUpdated($location))->toOthers();

        $ticket->load(['location', 'serviceCategory']);

        return response()->json([
            'message' => 'Tiket berhasil dibuat.',
            'data' => [
                'id' => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'location_name' => $ticket->location->name,
                'service_category' => $ticket->serviceCategory?->name,
                'customer_name' => $ticket->customer_name,
                'created_at' => $ticket->created_at->format('d-m-Y H:i'),
                'position' => $ticket->position,
                'estimated_wait_time' => $ticket->estimated_wait_time,
                'status_url' => route('tickets.show', $ticket),
            ],
        ], 201);
    }
}
