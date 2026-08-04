<?php

namespace App\Http\Controllers;

use App\Enums\LeadStatus;
use App\Http\Requests\FilterLeadRequest;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Models\Lead;
use App\Support\LeadFilters;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $filters = LeadFilters::normalize(
            $request->session()->get(LeadFilters::SESSION_KEY, []),
        );

        $leads = Lead::query()
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $query->where(function ($query) use ($filters) {
                    $query->where('name', 'like', "%{$filters['search']}%")
                        ->orWhere('email', 'like', "%{$filters['search']}%");
                });
            })
            ->when($filters['status'], function ($query, string $status) {
                $query->where('status', $status);
            })
            ->orderBy(Lead::DEFAULT_SORT_COLUMN, $filters['sort'])
            ->paginate(Lead::PER_PAGE)
            ->through(fn (Lead $lead): array => $this->leadPayload($lead));

        return Inertia::render('Leads/Index', [
            'leads' => $leads,
            'filters' => $filters,
            'filterOptions' => LeadFilters::options(),
        ]);
    }

    /**
     * Persist validated filters outside the URL.
     */
    public function filter(FilterLeadRequest $request): RedirectResponse
    {
        $request->session()->put(LeadFilters::SESSION_KEY, $request->filters());

        return redirect()->route('leads.index');
    }

    /**
     * Clear saved filters.
     */
    public function clearFilters(Request $request): RedirectResponse
    {
        $request->session()->forget(LeadFilters::SESSION_KEY);

        return redirect()->route('leads.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('Leads/Create', LeadFilters::options());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeadRequest $request): RedirectResponse
    {
        Lead::create($request->validated());

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lead $lead): Response
    {
        return Inertia::render('Leads/Edit', [
            'lead' => $this->leadPayload($lead),
            ...LeadFilters::options(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        $lead->update($request->validated());

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead deleted successfully.');
    }

    /**
     * @return array{id: int, name: string, email: string, phone: string, status: string, status_label: string, status_badge_class: string}
     */
    private function leadPayload(Lead $lead): array
    {
        $status = $lead->status instanceof LeadStatus
            ? $lead->status
            : LeadStatus::from($lead->status);

        return [
            'id' => $lead->id,
            'name' => $lead->name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'status' => $status->value,
            'status_label' => $status->label(),
            'status_badge_class' => $status->badgeClass(),
        ];
    }
}
