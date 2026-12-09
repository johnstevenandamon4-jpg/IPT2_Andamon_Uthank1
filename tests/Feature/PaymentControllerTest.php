<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_view_all_payment_allocations_for_a_selected_day(): void
    {
        $this->withoutVite();
        $firstDebtorId = $this->insertDebtor();
        $firstLoanId = $this->insertLoan($firstDebtorId);
        $firstScheduleId = $this->insertSchedule($firstLoanId, '2026-06-05', '0.00');
        $secondScheduleId = $this->insertSchedule($firstLoanId, '2026-07-05', '0.00');
        $thirdScheduleId = $this->insertSchedule($firstLoanId, '2026-08-05', '1300.00');
        $firstPaymentId = $this->insertPayment(3345, '5000.00', '2026-06-05 09:05:55');
        $this->insertAllocation($firstPaymentId, $firstScheduleId, '2100.00');
        $this->insertAllocation($firstPaymentId, $secondScheduleId, '2100.00');
        $this->insertAllocation($firstPaymentId, $thirdScheduleId, '800.00');

        $secondDebtorId = $this->insertDebtor('Ben', 'ben@example.test');
        $secondLoanId = $this->insertLoan($secondDebtorId);
        $fourthScheduleId = $this->insertSchedule($secondLoanId, '2026-06-05', '0.00');
        $secondPaymentId = $this->insertPayment(3346, '1000.00', '2026-06-05 11:10:00');
        $this->insertAllocation($secondPaymentId, $fourthScheduleId, '1000.00');
        $this->insertPayment(3347, '75.00', '2026-06-05 12:00:00');

        $outOfDayPaymentId = $this->insertPayment(3348, '600.00', '2026-06-06 09:00:00');
        $outOfDayScheduleId = $this->insertSchedule($firstLoanId, '2026-06-06', '0.00');
        $this->insertAllocation($outOfDayPaymentId, $outOfDayScheduleId, '600.00');

        $this->get(route('daily-collection.index', ['date' => '2026-06-05']))
            ->assertOk()
            ->assertViewIs('payments.index')
            ->assertSeeText('Daily Collection')
            ->assertSeeText('Time')
            ->assertSeeText('Loan ID')
            ->assertSeeText('Debtor')
            ->assertSeeText('Amount')
            ->assertSeeText('Payment Allocation')
            ->assertSeeText('3 collections for Jun 5, 2026.')
            ->assertSeeText('09:05:55')
            ->assertSeeText('11:10:00')
            ->assertSeeText((string) $firstLoanId)
            ->assertSeeText((string) $secondLoanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Ben Reyes')
            ->assertSeeText('₱5,000.00')
            ->assertSeeText('₱1,000.00')
            ->assertSeeText('₱75.00')
            ->assertSeeText('Receipt #3345')
            ->assertSeeText('Receipt #3346')
            ->assertSeeText('Receipt #3347')
            ->assertSeeText('Aug 5, 2026')
            ->assertSeeText('₱1,300.00')
            ->assertSeeText('Not allocated')
            ->assertDontSeeText('Receipt #3348');
    }

    public function test_guests_are_prompted_to_choose_a_date_before_payments_are_shown(): void
    {
        $this->withoutVite();

        $this->get(route('daily-collection.index'))
            ->assertOk()
            ->assertSeeText('Choose a date to see collections received that day.');
    }

    public function test_guests_see_an_empty_state_when_no_payments_were_received_on_a_date(): void
    {
        $this->withoutVite();

        $this->get(route('daily-collection.index', ['date' => '2026-06-05']))
            ->assertOk()
            ->assertSeeText('No collections were recorded on this date.');
    }

    public function test_guests_are_redirected_when_the_selected_date_is_invalid(): void
    {
        $this->withoutVite();
        $paymentsUrl = route('daily-collection.index');

        $this->from($paymentsUrl)
            ->get(route('daily-collection.index', ['date' => 'not-a-date']))
            ->assertRedirect($paymentsUrl)
            ->assertSessionHasErrors([
                'date' => 'Choose a valid date.',
            ]);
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

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 12000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }

    private function insertSchedule(int $loanId, string $date, string $balance): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => '2100.00',
            'principal' => '2000.00',
            'interest' => '100.00',
            'balance' => $balance,
        ]);
    }

    private function insertPayment(int $receiptNumber, string $amount, string $paidAt): int
    {
        return DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNumber,
            'paid_at' => $paidAt,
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
