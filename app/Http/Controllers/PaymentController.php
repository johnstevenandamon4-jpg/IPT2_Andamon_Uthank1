<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ], [
            'date.date_format' => 'Choose a valid date.',
        ]);

        $date = $validated['date'] ?? null;
        $payments = null;

        if ($date !== null) {
            $payments = Payment::query()
                ->whereDate('paid_at', $date)
                ->with('paidPaymentSchedules.paymentSchedule.loan.debtor')
                ->orderBy('paid_at')
                ->orderBy('id')
                ->paginate(25)
                ->withQueryString();
        }

        return view('payments.index', [
            'date' => $date,
            'payments' => $payments,
        ]);
    }
}
