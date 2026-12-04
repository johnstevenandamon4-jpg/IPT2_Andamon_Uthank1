<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with('debtor')
            ->orderBy('id')
            ->paginate(25);

        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor');

        $allocatedToLoan = static fn (Builder $query): Builder => $query->whereHas(
            'paymentSchedule',
            static fn (Builder $scheduleQuery): Builder => $scheduleQuery->where('loan_id', $loan->id)
        );

        $payments = Payment::whereHas('paidPaymentSchedules', $allocatedToLoan)
            ->withSum(['paidPaymentSchedules as loan_amount' => $allocatedToLoan], 'amount')
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();

        return view('loans.show', compact('loan', 'payments'));
    }
}
