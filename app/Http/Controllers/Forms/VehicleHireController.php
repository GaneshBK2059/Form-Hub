<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Models\VehicleHire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehicleHireController extends Controller
{
    public function index()
    {
        $vehicleHires = VehicleHire::latest()->paginate(10);
        return view('forms.vehicle-hires.index', compact('vehicleHires'));
    }

    public function create()
    {
        return view('forms.vehicle-hires.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'districts_to_cover' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.from_location' => 'required|string|max:100',
            'items.*.to_location' => 'required|string|max:100',
            'items.*.rate_per_tips' => 'required|numeric|min:0',
            'items.*.night_stay' => 'nullable|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // Process districts
            $districts = $request->districts_to_cover ? 
                array_map('trim', explode(',', $request->districts_to_cover)) : 
                [];

            // Calculate subtotal from items
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['rate_per_tips'] * $item['quantity'];
            }

            // Calculate VAT (13% if applicable)
            $vatAmount = $request->vat_applicable ? $subtotal * 0.13 : 0;

            // Calculate grand total
            $additions = $vatAmount + 
                        ($request->delivery_charge ?? 0) + 
                        ($request->service_charge ?? 0) + 
                        ($request->graphic_design ?? 0);

            $deductions = ($request->government_discount ?? 0) + 
                         ($request->agency_discount ?? 0) + 
                         ($request->cash_discount ?? 0) + 
                         ($request->special_discount ?? 0) + 
                         ($request->premium_discount ?? 0);

            $grandTotal = $subtotal + $additions - $deductions;

            // Create vehicle hire record
            $vehicleHire = VehicleHire::create([
                'date' => $request->date,
                'districts_to_cover' => $districts,
                'vat_applicable' => $request->vat_applicable === 'yes',
                'other_taxes_details' => $request->other_taxes_details,
                'vat_amount' => $vatAmount,
                'delivery_charge' => $request->delivery_charge ?? 0,
                'service_charge' => $request->service_charge ?? 0,
                'graphic_design' => $request->graphic_design ?? 0,
                'government_discount' => $request->government_discount ?? 0,
                'agency_discount' => $request->agency_discount ?? 0,
                'cash_discount' => $request->cash_discount ?? 0,
                'special_discount' => $request->special_discount ?? 0,
                'premium_discount' => $request->premium_discount ?? 0,
                'subtotal' => $subtotal,
                'grand_total' => $grandTotal,
                'terms_notes' => $request->terms_notes,
            ]);

            // Create items
            foreach ($request->items as $item) {
                $vehicleHire->items()->create([
                    'description' => $item['description'],
                    'from_location' => $item['from_location'],
                    'to_location' => $item['to_location'],
                    'rate_per_tips' => $item['rate_per_tips'],
                    'night_stay' => $item['night_stay'] ?? 0,
                    'remarks' => $item['remarks'] ?? null,
                    'quantity' => $item['quantity'],
                ]);
            }
        });

        return redirect()->route('vehicle-hires.index')
            ->with('success', 'Vehicle hire quotation created successfully.');
    }

    public function show(VehicleHire $vehicleHire)
    {
        $vehicleHire->load('items');
        return view('forms.vehicle-hires.show', compact('vehicleHire'));
    }

    public function edit(VehicleHire $vehicleHire)
    {
        $vehicleHire->load('items');
        return view('forms.vehicle-hires.edit', compact('vehicleHire'));
    }

    public function update(Request $request, VehicleHire $vehicleHire)
    {
        $request->validate([
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.from_location' => 'required|string|max:100',
            'items.*.to_location' => 'required|string|max:100',
            'items.*.rate_per_tips' => 'required|numeric|min:0',
            'items.*.night_stay' => 'nullable|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $vehicleHire) {
            // Process districts
            $districts = $request->districts_to_cover ? 
                array_map('trim', explode(',', $request->districts_to_cover)) : 
                [];

            // Calculate subtotal from items
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['rate_per_tips'] * $item['quantity'];
            }

            // Calculate VAT (13% if applicable)
            $vatAmount = $request->vat_applicable ? $subtotal * 0.13 : 0;

            // Calculate grand total
            $additions = $vatAmount + 
                        ($request->delivery_charge ?? 0) + 
                        ($request->service_charge ?? 0) + 
                        ($request->graphic_design ?? 0);

            $deductions = ($request->government_discount ?? 0) + 
                         ($request->agency_discount ?? 0) + 
                         ($request->cash_discount ?? 0) + 
                         ($request->special_discount ?? 0) + 
                         ($request->premium_discount ?? 0);

            $grandTotal = $subtotal + $additions - $deductions;

            // Update vehicle hire record
            $vehicleHire->update([
                'date' => $request->date,
                'districts_to_cover' => $districts,
                'vat_applicable' => $request->vat_applicable === 'yes',
                'other_taxes_details' => $request->other_taxes_details,
                'vat_amount' => $vatAmount,
                'delivery_charge' => $request->delivery_charge ?? 0,
                'service_charge' => $request->service_charge ?? 0,
                'graphic_design' => $request->graphic_design ?? 0,
                'government_discount' => $request->government_discount ?? 0,
                'agency_discount' => $request->agency_discount ?? 0,
                'cash_discount' => $request->cash_discount ?? 0,
                'special_discount' => $request->special_discount ?? 0,
                'premium_discount' => $request->premium_discount ?? 0,
                'subtotal' => $subtotal,
                'grand_total' => $grandTotal,
                'terms_notes' => $request->terms_notes,
            ]);

            // Delete existing items and create new ones
            $vehicleHire->items()->delete();
            
            foreach ($request->items as $item) {
                $vehicleHire->items()->create([
                    'description' => $item['description'],
                    'from_location' => $item['from_location'],
                    'to_location' => $item['to_location'],
                    'rate_per_tips' => $item['rate_per_tips'],
                    'night_stay' => $item['night_stay'] ?? 0,
                    'remarks' => $item['remarks'] ?? null,
                    'quantity' => $item['quantity'],
                ]);
            }
        });

        return redirect()->route('vehicle-hires.show', $vehicleHire)
            ->with('success', 'Vehicle hire quotation updated successfully.');
    }

    public function destroy(VehicleHire $vehicleHire)
    {
        $vehicleHire->delete();
        
        return redirect()->route('vehicle-hires.index')
            ->with('success', 'Vehicle hire quotation deleted successfully.');
    }
}