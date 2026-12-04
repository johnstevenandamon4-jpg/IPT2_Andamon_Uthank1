<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_with_debtor_names(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('ID')
            ->assertSeeText('Debtor name')
            ->assertSeeText('Type')
            ->assertSeeText('Terms')
            ->assertSeeText('Principal')
            ->assertSeeText('View')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('12')
            ->assertSeeText('₱12,000.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_can_filter_loans_by_type(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $monthlyLoanId = $this->insertLoan($debtorId);
        $this->insertLoan($debtorId, 'weekly');

        $this->get(route('loans.index', ['type' => 'monthly']))
            ->assertOk()
            ->assertSeeText('Filter by type')
            ->assertSeeText('Apply')
            ->assertSee('value="monthly" selected', false)
            ->assertViewHas('loans', fn (LengthAwarePaginator $loans): bool => $loans->total() === 1
                && $loans->first()->id === $monthlyLoanId
                && $loans->first()->type === 'monthly');
    }

    public function test_the_loan_type_filter_is_preserved_in_pagination_links(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $monthlyLoanIds = [];

        for ($number = 1; $number <= 26; $number++) {
            $monthlyLoanIds[] = $this->insertLoan($debtorId);
        }

        $this->insertLoan($debtorId, 'weekly');

        $this->get(route('loans.index', ['type' => 'monthly', 'page' => 2]))
            ->assertOk()
            ->assertSee('type=monthly')
            ->assertViewHas('loans', fn (LengthAwarePaginator $loans): bool => $loans->total() === 26
                && $loans->currentPage() === 2
                && $loans->first()->id === $monthlyLoanIds[25]);
    }

    public function test_guests_can_view_loan_details_and_only_its_allocated_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $otherLoanId = $this->insertLoan($debtorId);
        $loanScheduleId = $this->insertSchedule($loanId);
        $secondLoanScheduleId = $this->insertSchedule($loanId);
        $otherLoanScheduleId = $this->insertSchedule($otherLoanId);
        $paymentId = $this->insertPayment(9001, '140.00');
        $this->insertAllocation($paymentId, $loanScheduleId, '60.00');
        $this->insertAllocation($paymentId, $secondLoanScheduleId, '20.00');
        $this->insertAllocation($paymentId, $otherLoanScheduleId, '60.00');
        $unrelatedPaymentId = $this->insertPayment(9002, '50.00');
        $this->insertAllocation($unrelatedPaymentId, $otherLoanScheduleId, '50.00');

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('12')
            ->assertSeeText('₱12,000.00')
            ->assertSeeText('Interest rate')
            ->assertSeeText('12%')
            ->assertSeeText('Payments')
            ->assertSeeText('Dec 1, 2026')
            ->assertSeeText('9001')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('₱80.00')
            ->assertDontSeeText('9002')
            ->assertDontSeeText('₱140.00');
    }

    public function test_guests_see_an_empty_state_when_a_loan_has_no_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertSeeText('No payments recorded for this loan.');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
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

    private function insertSchedule(int $loanId): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-11-30',
            'payable' => '100.00',
            'principal' => '90.00',
            'interest' => '10.00',
            'balance' => '100.00',
        ]);
    }

    private function insertPayment(int $receiptNumber, string $amount): int
    {
        return DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNumber,
            'paid_at' => '2026-12-01 09:30:00',
            'method' => 'cash',
            'amount' => $amount,
            'payor' => 'Ana Reyes',
        ]);
    }

    private function insertAllocation(int $paymentId, int $scheduleId, string $amount): void
    {
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => $amount,
            'principal' => $amount,
            'interest' => '0.00',
        ]);
    }
}
