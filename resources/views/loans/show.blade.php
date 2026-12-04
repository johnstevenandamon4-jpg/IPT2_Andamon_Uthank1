<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-200">
                &larr; All loans
            </a>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight">Loan Details</h1>
            <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                Loan #{{ $loan->id }} &middot;
                <a href="{{ route('debtors.show', $loan->debtor) }}" class="font-semibold text-teal-800 hover:underline dark:text-teal-200">
                    {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                </a>
            </p>
        </div>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
            <section>
                <h2 class="border-b border-stone-300 pb-2 text-lg font-semibold dark:border-stone-700">Loan Information</h2>
                <dl class="grid grid-cols-1 gap-x-6 gap-y-4 py-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Loan ID</dt>
                        <dd class="mt-1 font-medium tabular-nums">{{ $loan->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Debtor</dt>
                        <dd class="mt-1 font-medium">
                            <a href="{{ route('debtors.show', $loan->debtor) }}" class="text-teal-800 hover:underline dark:text-teal-200">
                                {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                            </a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Type</dt>
                        <dd class="mt-1">{{ ucfirst($loan->type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Terms</dt>
                        <dd class="mt-1">{{ $loan->terms }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Principal</dt>
                        <dd class="mt-1 tabular-nums">₱{{ number_format($loan->principal, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Interest rate</dt>
                        <dd class="mt-1 tabular-nums">{{ $loan->interest_rate }}%</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Status</dt>
                        <dd class="mt-1">{{ ucfirst($loan->status) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Start date</dt>
                        <dd class="mt-1">{{ $loan->start_date->format('M j, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">End date</dt>
                        <dd class="mt-1">{{ $loan->end_date->format('M j, Y') }}</dd>
                    </div>
                </dl>
            </section>

            <section>
                <div class="flex items-baseline justify-between gap-4 border-b border-stone-300 pb-2 dark:border-stone-700">
                    <h2 class="text-lg font-semibold">Payments</h2>
                    <p class="text-sm text-stone-600 dark:text-stone-400">{{ number_format($payments->count()) }} recorded</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left text-sm">
                        <caption class="sr-only">Payments recorded for loan {{ $loan->id }}</caption>
                        <thead class="border-b border-stone-200 text-xs text-stone-600 dark:border-stone-800 dark:text-stone-400">
                            <tr>
                                <th scope="col" class="py-3 pr-3 font-medium">Date</th>
                                <th scope="col" class="py-3 pr-3 font-medium">OR No</th>
                                <th scope="col" class="py-3 pr-3 font-medium">Payee</th>
                                <th scope="col" class="py-3 text-right font-medium">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                            @forelse ($payments as $payment)
                                <tr>
                                    <td class="py-3 pr-3">{{ $payment->paid_at->format('M j, Y') }}</td>
                                    <td class="py-3 pr-3 tabular-nums">{{ $payment->receipt_no }}</td>
                                    <td class="py-3 pr-3">{{ $payment->payor }}</td>
                                    <td class="py-3 text-right tabular-nums">₱{{ number_format($payment->loan_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-stone-600 dark:text-stone-400">No payments recorded for this loan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
