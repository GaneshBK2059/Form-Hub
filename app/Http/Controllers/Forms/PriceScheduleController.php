<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Models\PriceSchedule;
use App\Models\PriceScheduleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PriceScheduleController extends Controller
{
    public function index()
    {
        $schedules  = PriceSchedule::withCount('items')
            ->latest()
            ->paginate(15);
            
        // Pass as 'schedules' to match the view
        return view('forms.price-schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('forms.price-schedules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bidder_name' => 'required|string|max:255',
            'invitation_no' => 'nullable|string|max:100',
            'signed_by' => 'nullable|string|max:255',
            'capacity' => 'nullable|string|max:100',
            'organization' => 'nullable|string|max:255',
            'bid_date' => 'nullable|date',
            'notes' => 'nullable|string',
            
            'items' => 'required|array|min:1',
            'items.*.item_description' => 'required|string|max:500',
            'items.*.country_of_origin' => 'nullable|string|max:100',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
            'items.*.price_in_words' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            // Calculate totals
            $subtotal = collect($validated['items'])->sum(function($item) {
                return $item['total_price'];
            });
            
            $vat = $request->input('vat', 0);
            $grandTotal = $subtotal + $vat;

            // Create price schedule
            $priceSchedule = PriceSchedule::create([
                'reference_no' => 'PS-' . date('Ymd') . '-' . Str::random(6),
                'bidder_name' => $validated['bidder_name'],
                'invitation_no' => $validated['invitation_no'] ?? null,
                'signed_by' => $validated['signed_by'] ?? null,
                'capacity' => $validated['capacity'] ?? null,
                'organization' => $validated['organization'] ?? null,
                'bid_date' => $validated['bid_date'] ?? now(),
                'subtotal' => $subtotal,
                'vat_amount' => $vat,
                'grand_total' => $grandTotal,
                'notes' => $validated['notes'] ?? null,
                'status' => 'submitted',
            ]);

            // Create items
            foreach ($validated['items'] as $index => $itemData) {
                $priceSchedule->items()->create([
                    'item_description' => $itemData['item_description'],
                    'country_of_origin' => $itemData['country_of_origin'] ?? null,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $itemData['total_price'],
                    'price_in_words' => $itemData['price_in_words'] ?? null,
                    'serial_no' => $index + 1,
                ]);
            }
        });

        return redirect()->route('price-schedules.index')
            ->with('success', 'Price schedule submitted successfully.');
    }

    public function show(PriceSchedule $priceSchedule)
    {
        $priceSchedule->load('items');
        return view('forms.price-schedules.show', compact('priceSchedule'));
    }

    public function edit(PriceSchedule $priceSchedule)
    {
        $priceSchedule->load('items');
        return view('forms.price-schedules.create', compact('priceSchedule'));
    }

    public function update(Request $request, PriceSchedule $priceSchedule)
    {
        $validated = $request->validate([
            'bidder_name' => 'required|string|max:255',
            'invitation_no' => 'nullable|string|max:100',
            'signed_by' => 'nullable|string|max:255',
            'capacity' => 'nullable|string|max:100',
            'organization' => 'nullable|string|max:255',
            'bid_date' => 'nullable|date',
            'notes' => 'nullable|string',
            
            'items' => 'required|array|min:1',
            'items.*.item_description' => 'required|string|max:500',
            'items.*.country_of_origin' => 'nullable|string|max:100',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
            'items.*.price_in_words' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $priceSchedule) {
            // Calculate totals
            $subtotal = collect($validated['items'])->sum(function($item) {
                return $item['total_price'];
            });
            
            $vat = $request->input('vat', 0);
            $grandTotal = $subtotal + $vat;

            // Update price schedule
            $priceSchedule->update([
                'bidder_name' => $validated['bidder_name'],
                'invitation_no' => $validated['invitation_no'] ?? null,
                'signed_by' => $validated['signed_by'] ?? null,
                'capacity' => $validated['capacity'] ?? null,
                'organization' => $validated['organization'] ?? null,
                'bid_date' => $validated['bid_date'] ?? $priceSchedule->bid_date,
                'subtotal' => $subtotal,
                'vat_amount' => $vat,
                'grand_total' => $grandTotal,
                'notes' => $validated['notes'] ?? null,
                'status' => 'updated',
            ]);

            // Delete existing items and create new ones
            $priceSchedule->items()->delete();
            
            foreach ($validated['items'] as $index => $itemData) {
                $priceSchedule->items()->create([
                    'item_description' => $itemData['item_description'],
                    'country_of_origin' => $itemData['country_of_origin'] ?? null,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $itemData['total_price'],
                    'price_in_words' => $itemData['price_in_words'] ?? null,
                    'serial_no' => $index + 1,
                ]);
            }
        });

        return redirect()->route('price-schedules.show', $priceSchedule)
            ->with('success', 'Price schedule updated successfully.');
    }

    public function destroy(PriceSchedule $priceSchedule)
    {
        DB::transaction(function () use ($priceSchedule) {
            $priceSchedule->items()->delete();
            $priceSchedule->delete();
        });

        return redirect()->route('price-schedules.index')
            ->with('success', 'Price schedule deleted successfully.');
    }

    public function duplicate(PriceSchedule $priceSchedule)
    {
        DB::transaction(function () use ($priceSchedule) {
            $newSchedule = $priceSchedule->replicate();
            $newSchedule->reference_no = 'PS-' . date('Ymd') . '-' . Str::random(6);
            $newSchedule->status = 'draft';
            $newSchedule->save();

            foreach ($priceSchedule->items as $item) {
                $newItem = $item->replicate();
                $newItem->price_schedule_id = $newSchedule->id;
                $newItem->save();
            }
        });

        return redirect()->route('price-schedules.index')
            ->with('success', 'Price schedule duplicated successfully.');
    }

    // Optional: Export to PDF
    public function exportPDF(PriceSchedule $priceSchedule)
    {
        $priceSchedule->load('items');
        // You can implement PDF export here using DomPDF
        // return view('forms.price-schedules.pdf', compact('priceSchedule'));
    }
}