<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_debtors_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.index'));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('ID')
            ->assertSeeText('Address')
            ->assertSeeText('Phone')
            ->assertSeeText('Credit limit')
            ->assertSeeText('View')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('09000000001')
            ->assertSee(route('debtors.show', $debtorId));
    }

    public function test_the_debtor_directory_is_paginated(): void
    {
        $this->withoutVite();

        for ($number = 1; $number <= 26; $number++) {
            $this->insertDebtor(
                'Ana '.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                "ana-{$number}@example.test"
            );
        }

        $this->get(route('debtors.index', ['page' => 2]))
            ->assertOk()
            ->assertSeeText('Ana 26')
            ->assertDontSeeText('Ana 01');
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_guests_can_view_debtor_details_and_related_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $response = $this->get(route('debtors.show', $debtorId));

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('09000000001')
            ->assertSeeText('₱30,000.00')
            ->assertSeeText('Monthly')
            ->assertSeeText('₱12,000.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_can_filter_a_debtors_loans_by_type(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $monthlyLoanId = $this->insertLoan($debtorId);
        $weeklyLoanId = $this->insertLoan($debtorId, 'weekly');

        $this->get(route('debtors.show', ['debtor' => $debtorId, 'type' => 'weekly']))
            ->assertOk()
            ->assertSeeText('Weekly')
            ->assertSee('value="weekly" selected', false)
            ->assertSee(route('loans.show', $weeklyLoanId))
            ->assertDontSee(route('loans.show', $monthlyLoanId));
    }

    public function test_guests_are_redirected_when_filtering_debtors_loans_by_an_invalid_type(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $debtorUrl = route('debtors.show', $debtorId);

        $this->from($debtorUrl)
            ->get(route('debtors.show', ['debtor' => $debtorId, 'type' => 'invalid']))
            ->assertRedirect($debtorUrl)
            ->assertSessionHasErrors([
                'type' => 'The selected type is invalid.',
            ]);
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
    }

    private function insertDebtor(string $fname = 'Ana', string $email = 'ana@example.test'): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => $fname,
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => $email,
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId, string $type = 'monthly'): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'principal' => 12000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }
}
