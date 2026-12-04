<?php

namespace App\Http\Controllers;

use App\Models\Debtor;
use App\Models\Loan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DebtorController extends Controller
{
    public function index(): View
    {
        $debtors = Debtor::orderBy('lname')
            ->orderBy('fname')
            ->orderBy('id')
            ->paginate(25);

        return view('debtors.index', ['debtors' => $debtors]);
    }

    public function show(Request $request, Debtor $debtor): View
    {
        $validated = $request->validate([
            'type' => ['nullable', Rule::in(array_keys(Loan::TYPES))],
        ]);
        $type = $validated['type'] ?? null;
        $loans = $debtor->loans()
            ->when($type, static fn (Builder $query): Builder => $query->where('type', $type))
            ->get();

        return view('debtors.show', [
            'debtor' => $debtor,
            'loans' => $loans,
            'type' => $type,
            'loanTypes' => Loan::TYPES,
        ]);
    }
}
