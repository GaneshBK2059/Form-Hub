<?php

namespace App\Http\Controllers\Forms;

use App\Http\Controllers\Controller;
use App\Models\FinancialProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialProposalController extends Controller
{
    public function index()
    {
        $proposals = FinancialProposal::withCount('routes')
            ->latest()
            ->paginate(10);
        return view('forms.financial-proposals.index', compact('proposals'));
    }

    public function create()
    {
        return view('forms.financial-proposals.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'company_name' => 'nullable|string|max:255',
            'routes' => 'required|array|min:1',
            'routes.*.from_location' => 'required|string|max:100',
            'routes.*.to_location' => 'required|string|max:100',
            'routes.*.district_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            // Create proposal record
            $proposal = FinancialProposal::create([
                'date' => $request->date,
                'company_name' => $request->company_name,
                'notes' => $request->notes,
                'terms' => $this->getDefaultTerms(),
            ]);

            // Create routes
            foreach ($request->routes as $route) {
                $proposal->routes()->create([
                    'from_location' => $route['from_location'],
                    'to_location' => $route['to_location'],
                    'district_name' => $route['district_name'] ?? null,
                    'mahendra_scorpio_normal_ac' => $route['mahendra_scorpio_normal_ac'] ?? 0,
                    'mahendra_scorpio_4wd_ac' => $route['mahendra_scorpio_4wd_ac'] ?? 0,
                    'car_toyota_hyundai_ac' => $route['car_toyota_hyundai_ac'] ?? 0,
                    'toyota_vigo_hilux_4x4_ac' => $route['toyota_vigo_hilux_4x4_ac'] ?? 0,
                    'toyota_land_cruiser_prado_ac' => $route['toyota_land_cruiser_prado_ac'] ?? 0,
                    'toyota_land_cruiser_ac' => $route['toyota_land_cruiser_ac'] ?? 0,
                    'coaster_18_22_ac' => $route['coaster_18_22_ac'] ?? 0,
                    'sutlej_tourist_coach_30_35_ac' => $route['sutlej_tourist_coach_30_35_ac'] ?? 0,
                    'minibus_tourist_25_30_ac' => $route['minibus_tourist_25_30_ac'] ?? 0,
                    'rate_per_km' => $route['rate_per_km'] ?? 0,
                    'remarks' => $route['remarks'] ?? null,
                ]);
            }
        });

        return redirect()->route('financial-proposals.index')
            ->with('success', 'Financial proposal created successfully.');
    }

    public function show(FinancialProposal $financialProposal)
    {
        $financialProposal->load('routes');
        return view('forms.financial-proposals.show', compact('financialProposal'));
    }

    public function edit(FinancialProposal $financialProposal)
    {
        $financialProposal->load('routes');
        return view('forms.financial-proposals.create', compact('financialProposal'));
    }

    public function update(Request $request, FinancialProposal $financialProposal)
    {
        $request->validate([
            'date' => 'required|date',
            'company_name' => 'nullable|string|max:255',
            'routes' => 'required|array|min:1',
            'routes.*.from_location' => 'required|string|max:100',
            'routes.*.to_location' => 'required|string|max:100',
            'routes.*.district_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $financialProposal) {
            // Update proposal record
            $financialProposal->update([
                'date' => $request->date,
                'company_name' => $request->company_name,
                'notes' => $request->notes,
            ]);

            // Delete existing routes and create new ones
            $financialProposal->routes()->delete();
            
            foreach ($request->routes as $route) {
                $financialProposal->routes()->create([
                    'from_location' => $route['from_location'],
                    'to_location' => $route['to_location'],
                    'district_name' => $route['district_name'] ?? null,
                    'mahendra_scorpio_normal_ac' => $route['mahendra_scorpio_normal_ac'] ?? 0,
                    'mahendra_scorpio_4wd_ac' => $route['mahendra_scorpio_4wd_ac'] ?? 0,
                    'car_toyota_hyundai_ac' => $route['car_toyota_hyundai_ac'] ?? 0,
                    'toyota_vigo_hilux_4x4_ac' => $route['toyota_vigo_hilux_4x4_ac'] ?? 0,
                    'toyota_land_cruiser_prado_ac' => $route['toyota_land_cruiser_prado_ac'] ?? 0,
                    'toyota_land_cruiser_ac' => $route['toyota_land_cruiser_ac'] ?? 0,
                    'coaster_18_22_ac' => $route['coaster_18_22_ac'] ?? 0,
                    'sutlej_tourist_coach_30_35_ac' => $route['sutlej_tourist_coach_30_35_ac'] ?? 0,
                    'minibus_tourist_25_30_ac' => $route['minibus_tourist_25_30_ac'] ?? 0,
                    'rate_per_km' => $route['rate_per_km'] ?? 0,
                    'remarks' => $route['remarks'] ?? null,
                ]);
            }
        });

        return redirect()->route('financial-proposals.show', $financialProposal)
            ->with('success', 'Financial proposal updated successfully.');
    }

    public function destroy(FinancialProposal $financialProposal)
    {
        $financialProposal->delete();
        
        return redirect()->route('financial-proposals.index')
            ->with('success', 'Financial proposal deleted successfully.');
    }

    private function getDefaultTerms()
    {
        return [
            'Rates must be inclusive of all taxes.',
            'Rates quoted must be with fuel & driver.',
            'Company must ensure the accommodation of the driver at hotel during field visit.',
            'DCA will not be responsible for any expense related to driver (e.g. stay, lunch, overtime etc.) so all prices must include such expenses.',
            'All the models must be later than 2015.',
            'The rates of different models shall be quoted separately if different.',
            'If the vehicle fares for different areas are not the same, the firm should quote separate rates for each area.',
        ];
    }
}