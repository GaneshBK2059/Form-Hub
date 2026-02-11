<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Models\CustomerQuotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerQuotationController extends Controller
{
    public function index()
    {
        // Remove 'vehicles' from withCount since we don't have that relationship anymore
        $quotations = CustomerQuotation::withCount('items')
            ->latest()
            ->paginate(10);
        
        return view('forms.customer-quotations.index', compact('quotations'));
    }

    public function create()
    {
        return view('forms.customer-quotations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.unit_rate' => 'required|numeric|min:0',
            'districts_to_cover' => 'nullable|string',
            'quote_validity_requirements.description' => 'nullable|string',
            'quote_validity_requirements.note' => 'nullable|string',
            'vendor_eligibility_requirements.description' => 'nullable|string',
            'vendor_eligibility_requirements.note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            // Calculate subtotal from items
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['unit_rate'];
            }

            // Create quotation record
            $quotation = CustomerQuotation::create([
                'date' => $request->date,
                'districts_to_cover' => $request->districts_to_cover,
                'vat_applicable' => $request->vat_applicable === 'yes',
                'other_taxes_details' => $request->other_taxes_details,
                'quote_validity_requirements' => $request->quote_validity_requirements,
                'vendor_eligibility_requirements' => $request->vendor_eligibility_requirements,
                'subtotal' => $subtotal,
                'grand_total' => $subtotal, // Simple total for now
            ]);

            // Create items
            foreach ($request->items as $item) {
                $quotation->items()->create([
                    'item_code' => $item['item_code'] ?? null,
                    'description' => $item['description'],
                    'unit_rate' => $item['unit_rate'],
                    'remarks' => $item['remarks'] ?? null,
                ]);
            }
        });

        return redirect()->route('customer-quotations.index')
            ->with('success', 'Customer quotation created successfully.');
    }

    public function show(CustomerQuotation $customerQuotation)
    {
        $customerQuotation->load(['items', 'vehicles']);
        return view('customer-quotations.show', compact('customerQuotation'));
    }

    public function edit(CustomerQuotation $customerQuotation)
    {
        $customerQuotation->load(['items', 'vehicles']);
        return view('customer-quotations.edit', compact('customerQuotation'));
    }

    public function update(Request $request, CustomerQuotation $customerQuotation)
    {
        $request->validate([
            'date' => 'required|date',
            'customer_name' => 'nullable|string|max:255',
            'customer_address' => 'nullable|string|max:500',
            'customer_phone' => 'nullable|string|max:20',
            'districts_to_cover' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.unit_rate' => 'required|numeric|min:0',
            'vehicles' => 'nullable|array',
            'vehicles.*.from_location' => 'required_with:vehicles|string|max:100',
            'vehicles.*.to_location' => 'required_with:vehicles|string|max:100',
        ]);

        DB::transaction(function () use ($request, $customerQuotation) {
            // Calculate subtotal from items
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['unit_rate'];
            }

            // Calculate VAT (13% if applicable)
            $vatAmount = $request->vat_applicable === 'yes' ? $subtotal * 0.13 : 0;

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

            // Update quotation record
            $customerQuotation->update([
                'date' => $request->date,
                'customer_name' => $request->customer_name,
                'customer_address' => $request->customer_address,
                'customer_phone' => $request->customer_phone,
                'districts_to_cover' => $request->districts_to_cover,
                'vat_applicable' => $request->vat_applicable === 'yes',
                'other_taxes_details' => $request->other_taxes_details,
                'quote_validity_requirements' => $request->quote_validity_requirements,
                'vendor_eligibility_requirements' => $request->vendor_eligibility_requirements,
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'delivery_charge' => $request->delivery_charge ?? 0,
                'service_charge' => $request->service_charge ?? 0,
                'graphic_design' => $request->graphic_design ?? 0,
                'government_discount' => $request->government_discount ?? 0,
                'agency_discount' => $request->agency_discount ?? 0,
                'cash_discount' => $request->cash_discount ?? 0,
                'special_discount' => $request->special_discount ?? 0,
                'premium_discount' => $request->premium_discount ?? 0,
                'grand_total' => $grandTotal,
                'terms_notes' => $request->terms_notes,
            ]);

            // Delete existing items and create new ones
            $customerQuotation->items()->delete();
            foreach ($request->items as $item) {
                $customerQuotation->items()->create([
                    'item_code' => $item['item_code'] ?? null,
                    'description' => $item['description'],
                    'specification' => $item['specification'] ?? null,
                    'unit_rate' => $item['unit_rate'],
                    'remarks' => $item['remarks'] ?? null,
                ]);
            }

            // Delete existing vehicles and create new ones
            $customerQuotation->vehicles()->delete();
            if ($request->has('vehicles')) {
                foreach ($request->vehicles as $vehicle) {
                    $customerQuotation->vehicles()->create([
                        'from_location' => $vehicle['from_location'],
                        'to_location' => $vehicle['to_location'],
                        'district_name' => $vehicle['district_name'] ?? null,
                        'mahendra_scorpio_normal_ac' => $vehicle['mahendra_scorpio_normal_ac'] ?? 0,
                        'mahendra_scorpio_4wd_ac' => $vehicle['mahendra_scorpio_4wd_ac'] ?? 0,
                        'car_toyota_hyundai_ac' => $vehicle['car_toyota_hyundai_ac'] ?? 0,
                        'toyota_vigo_hilux_4x4_ac' => $vehicle['toyota_vigo_hilux_4x4_ac'] ?? 0,
                        'toyota_land_cruiser_prado_ac' => $vehicle['toyota_land_cruiser_prado_ac'] ?? 0,
                        'toyota_land_cruiser_ac' => $vehicle['toyota_land_cruiser_ac'] ?? 0,
                        'coaster_18_22_ac' => $vehicle['coaster_18_22_ac'] ?? 0,
                        'sutlej_tourist_coach_30_35_ac' => $vehicle['sutlej_tourist_coach_30_35_ac'] ?? 0,
                        'minibus_tourist_25_30_ac' => $vehicle['minibus_tourist_25_30_ac'] ?? 0,
                        'rate_per_km' => $vehicle['rate_per_km'] ?? 0,
                        'remarks' => $vehicle['remarks'] ?? null,
                    ]);
                }
            }
        });

        return redirect()->route('customer-quotations.show', $customerQuotation)
            ->with('success', 'Customer quotation updated successfully.');
    }
    
    public function destroy(CustomerQuotation $customerQuotation)
    {
        $customerQuotation->delete();
        
        return redirect()->route('customer-quotations.index')
            ->with('success', 'Customer quotation deleted successfully.');
    }
}