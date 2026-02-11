<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Models\PrintingEstimate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrintingEstimateController extends Controller
{
    public function index()
    {
        $estimates = PrintingEstimate::withCount('items')
            ->latest()
            ->paginate(10);
        return view('forms.printing-estimates.index', compact('estimates'));
    }

    public function create()
    {
        return view('forms.printing-estimates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'warehouse' => 'nullable|string|max:255',
            'name_works' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.unit' => 'required|string|max:50',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.rate_in_rs' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            // Calculate subtotal from items
            $subtotal = 0;
            $itemsData = [];
            
            foreach ($request->items as $item) {
                $totalAmount = $item['quantity'] * $item['rate_in_rs'];
                $subtotal += $totalAmount;
                
                $itemsData[] = [
                    'description' => $item['description'],
                    'unit' => $item['unit'],
                    'quantity' => $item['quantity'],
                    'rate_in_rs' => $item['rate_in_rs'],
                    'rate_in_amount' => $item['rate_in_rs'], // Same as rate_in_rs for now
                    'total_amount' => $totalAmount,
                    'remarks' => $item['remarks'] ?? null,
                ];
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

            // Create estimate record
            $estimate = PrintingEstimate::create([
                'date' => $request->date,
                'warehouse' => $request->warehouse,
                'name_works' => $request->name_works,
                'vat_applicable' => $request->vat_applicable === 'yes',
                'delivery_charge' => $request->delivery_charge ?? 0,
                'service_charge' => $request->service_charge ?? 0,
                'graphic_design' => $request->graphic_design ?? 0,
                'government_discount' => $request->government_discount ?? 0,
                'agency_discount' => $request->agency_discount ?? 0,
                'cash_discount' => $request->cash_discount ?? 0,
                'special_discount' => $request->special_discount ?? 0,
                'premium_discount' => $request->premium_discount ?? 0,
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'grand_total' => $grandTotal,
                'remarks' => $request->remarks,
            ]);

            // Create items
            foreach ($itemsData as $item) {
                $estimate->items()->create($item);
            }
        });

        return redirect()->route('printing-estimates.index')
            ->with('success', 'Printing estimate created successfully.');
    }

    public function show(PrintingEstimate $printingEstimate)
    {
        $printingEstimate->load('items');
        return view('forms.printing-estimates.show', compact('printingEstimate'));
    }

    public function edit(PrintingEstimate $printingEstimate)
    {
        $printingEstimate->load('items');
        return view('forms.printing-estimates.create', compact('printingEstimate'));
    }

    public function update(Request $request, PrintingEstimate $printingEstimate)
    {
        $request->validate([
            'date' => 'required|date',
            'warehouse' => 'nullable|string|max:255',
            'name_works' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.unit' => 'required|string|max:50',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.rate_in_rs' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $printingEstimate) {
            // Calculate subtotal from items
            $subtotal = 0;
            $itemsData = [];
            
            foreach ($request->items as $item) {
                $totalAmount = $item['quantity'] * $item['rate_in_rs'];
                $subtotal += $totalAmount;
                
                $itemsData[] = [
                    'description' => $item['description'],
                    'unit' => $item['unit'],
                    'quantity' => $item['quantity'],
                    'rate_in_rs' => $item['rate_in_rs'],
                    'rate_in_amount' => $item['rate_in_rs'],
                    'total_amount' => $totalAmount,
                    'remarks' => $item['remarks'] ?? null,
                ];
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

            // Update estimate record
            $printingEstimate->update([
                'date' => $request->date,
                'warehouse' => $request->warehouse,
                'name_works' => $request->name_works,
                'vat_applicable' => $request->vat_applicable === 'yes',
                'delivery_charge' => $request->delivery_charge ?? 0,
                'service_charge' => $request->service_charge ?? 0,
                'graphic_design' => $request->graphic_design ?? 0,
                'government_discount' => $request->government_discount ?? 0,
                'agency_discount' => $request->agency_discount ?? 0,
                'cash_discount' => $request->cash_discount ?? 0,
                'special_discount' => $request->special_discount ?? 0,
                'premium_discount' => $request->premium_discount ?? 0,
                'subtotal' => $subtotal,
                'vat_amount' => $vatAmount,
                'grand_total' => $grandTotal,
                'remarks' => $request->remarks,
            ]);

            // Delete existing items and create new ones
            $printingEstimate->items()->delete();
            foreach ($itemsData as $item) {
                $printingEstimate->items()->create($item);
            }
        });

        return redirect()->route('printing-estimates.show', $printingEstimate)
            ->with('success', 'Printing estimate updated successfully.');
    }

    public function destroy(PrintingEstimate $printingEstimate)
    {
        $printingEstimate->delete();
        
        return redirect()->route('printing-estimates.index')
            ->with('success', 'Printing estimate deleted successfully.');
    }
}