<?php

namespace Tests\Feature;

use App\Enums\LeadSortDirection;
use App\Enums\LeadStatus;
use App\Models\Lead;
use App\Models\User;
use App\Support\LeadFilters;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LeadManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_lead_filters_are_validated_before_they_are_stored(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('leads.index'))
            ->post(route('leads.filters.store'), [
                'search' => str_repeat('a', LeadFilters::SEARCH_MAX_LENGTH + 1),
                'status' => 'Invalid',
                'sort' => 'sideways',
            ]);

        $response->assertRedirect(route('leads.index', absolute: false));
        $response->assertSessionHasErrors(['search', 'status', 'sort']);
        $this->assertFalse(session()->has(LeadFilters::SESSION_KEY));
    }

    public function test_lead_filters_are_applied_without_filter_query_parameters(): void
    {
        $user = User::factory()->create();

        Lead::create([
            'name' => 'Asha Contacted',
            'email' => 'asha@example.com',
            'phone' => '1111111111',
            'status' => LeadStatus::Contacted->value,
        ]);

        Lead::create([
            'name' => 'Ben New',
            'email' => 'ben@example.com',
            'phone' => '2222222222',
            'status' => LeadStatus::NewLead->value,
        ]);

        $response = $this->actingAs($user)->post(route('leads.filters.store'), [
            'search' => 'asha',
            'status' => LeadStatus::Contacted->value,
            'sort' => LeadSortDirection::OldestFirst->value,
        ]);

        $response->assertRedirect(route('leads.index', absolute: false));

        $this
            ->actingAs($user)
            ->get(route('leads.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Leads/Index')
                ->where('filters.search', 'asha')
                ->where('filters.status', LeadStatus::Contacted->value)
                ->where('filters.sort', LeadSortDirection::OldestFirst->value)
                ->has('leads.data', 1)
                ->where('leads.data.0.email', 'asha@example.com')
                ->where('leads.data.0.status_label', LeadStatus::Contacted->label())
                ->where('leads.data.0.status_badge_class', LeadStatus::Contacted->badgeClass())
            );
    }

    public function test_lead_create_still_uses_request_validation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('leads.store'), [
            'name' => 'Invalid Status',
            'email' => 'invalid-status@example.com',
            'phone' => '3333333333',
            'status' => 'Invalid',
        ]);

        $response->assertSessionHasErrors('status');
        $this->assertDatabaseMissing('leads', [
            'email' => 'invalid-status@example.com',
        ]);
    }
}
