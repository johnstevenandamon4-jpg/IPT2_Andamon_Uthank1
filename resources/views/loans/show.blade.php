<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-200">
                &larr; All loans
            </a>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
            <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                For <a href="{{ route('debtors.show', $loan->debtor) }}" class="font-semibold text-teal-800 hover:underline dark:text-teal-200">
                    {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                </a>
            </p>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-lg font-semibold">Loan details</h2>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <dt class="text-sm font-medium text-stone-600 dark:text-stone-400">Type</dt>
                    <dd class="mt-1">{{ ucfirst($loan->type) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-stone-600 dark:text-stone-400">Terms</dt>
                    <dd class="mt-1">{{ $loan->terms }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-stone-600 dark:text-stone-400">Principal</dt>
                    <dd class="mt-1 tabular-nums">₱{{ number_format($loan->principal, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-stone-600 dark:text-stone-400">Status</dt>
                    <dd class="mt-1">{{ ucfirst($loan->status) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-stone-600 dark:text-stone-400">Start date</dt>
                    <dd class="mt-1">{{ $loan->start_date->format('M j, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-stone-600 dark:text-stone-400">End date</dt>
                    <dd class="mt-1">{{ $loan->end_date->format('M j, Y') }}</dd>
                </div>
            </dl>
        </section>

        <section class="flex flex-col gap-4">
            <div>
                <h2 class="text-xl font-semibold">Recorded payments</h2>
                <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">{{ number_format($payments->count()) }} payments</p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Payments recorded for loan {{ $loan->id }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-5 py-3 font-semibold">OR No</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Payee</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr>
                                <td class="px-5 py-4">{{ $payment->paid_at->format('M j, Y') }}</td>
                                <td class="px-5 py-4 tabular-nums">{{ $payment->receipt_no }}</td>
                                <td class="px-5 py-4">{{ $payment->payor }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->loan_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments recorded for this loan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
