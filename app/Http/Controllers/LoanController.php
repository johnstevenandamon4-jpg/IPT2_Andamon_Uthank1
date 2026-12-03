<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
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

        $forThisLoan = fn ($q) => $q->whereHas(
            'paymentSchedule',
            fn ($s) => $s->where('loan_id', $loan->id)
        );

        $payments = Payment::whereHas('paidPaymentSchedules', $forThisLoan)
            ->withSum(['paidPaymentSchedules as loan_amount' => $forThisLoan], 'amount')
            ->orderBy('paid_at')
            ->get();

        return view('loans.show', compact('loan', 'payments'));
    }
}