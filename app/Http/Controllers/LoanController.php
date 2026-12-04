<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LoanController extends Controller
{
    private const LOAN_TYPES = [
        'monthly' => 'Monthly',
        'weekly' => 'Weekly',
        'daily' => 'Daily',
    ];

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', Rule::in(array_keys(self::LOAN_TYPES))],
        ]);
        $type = $validated['type'] ?? null;

        $loans = Loan::with('debtor')
            ->when($type, static fn (Builder $query): Builder => $query->where('type', $type))
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'type' => $type,
            'loanTypes' => self::LOAN_TYPES,
        ]);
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
