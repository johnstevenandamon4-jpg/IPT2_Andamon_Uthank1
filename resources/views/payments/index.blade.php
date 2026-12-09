<x-layouts.app title="Daily Collection">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Daily Collection</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                View collections received on a selected date and the installments they cover.
            </p>
        </div>

        <form method="GET" action="{{ route('daily-collection.index') }}" class="flex flex-wrap items-end justify-end gap-3">
            <div class="flex flex-col gap-1">
                <label for="date" class="text-sm font-medium text-stone-700 dark:text-stone-300">Collection date</label>
                <input id="date" name="date" type="date" value="{{ old('date', $date) }}"
                    class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100">
                @error('date')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 dark:bg-teal-600 dark:hover:bg-teal-500">
                Go
            </button>
        </form>

        @if ($date === null)
            <p class="rounded-xl border border-stone-200 bg-white px-5 py-8 text-center text-stone-600 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-400">
                Choose a date to see collections received that day.
            </p>
        @elseif ($payments->isEmpty())
            <p class="rounded-xl border border-stone-200 bg-white px-5 py-8 text-center text-stone-600 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-400">
                No collections were recorded on this date.
            </p>
        @else
            <p class="text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($payments->total()) }} {{ Str::plural('collection', $payments->total()) }}
                for {{ \Illuminate\Support\Carbon::parse($date)->format('M j, Y') }}.
            </p>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Collections received on {{ $date }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Time</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Loan ID</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Debtor</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Payment Allocation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @foreach ($payments as $payment)
                            @php($allocationsByLoan = $payment->paidPaymentSchedules->groupBy(fn ($allocation) => $allocation->paymentSchedule->loan_id))

                            @forelse ($allocationsByLoan as $allocations)
                                @php($loan = $allocations->first()->paymentSchedule->loan)
                                <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                    <td class="px-5 py-4 tabular-nums">{{ $payment->paid_at->format('H:i:s') }}</td>
                                    <td class="px-5 py-4 tabular-nums">{{ $loan->id }}</td>
                                    <td class="px-5 py-4">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                                    <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($allocations->sum('amount'), 2) }}</td>
                                    <td class="min-w-96 px-5 py-4">
                                        <p class="mb-2 font-semibold">Receipt #{{ $payment->receipt_no }}</p>
                                        <ul class="flex flex-col gap-2">
                                            @foreach ($allocations as $allocation)
                                                <li class="flex flex-wrap gap-x-3 gap-y-1 text-stone-700 dark:text-stone-300">
                                                    <span>Installment #{{ $allocation->paymentSchedule->id }}</span>
                                                    <span>Due {{ $allocation->paymentSchedule->date->format('M j, Y') }}</span>
                                                    <span>Paid ₱{{ number_format($allocation->amount, 2) }}</span>
                                                    @if ($allocation->paymentSchedule->balance !== null)
                                                        <span>Balance ₱{{ number_format($allocation->paymentSchedule->balance, 2) }}</span>
                                                    @else
                                                        <span>Balance unavailable</span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @empty
                                <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                    <td class="px-5 py-4 tabular-nums">{{ $payment->paid_at->format('H:i:s') }}</td>
                                    <td class="px-5 py-4">--</td>
                                    <td class="px-5 py-4">--</td>
                                    <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold">Receipt #{{ $payment->receipt_no }}</p>
                                        <p class="mt-1 text-stone-600 dark:text-stone-400">Not allocated</p>
                                    </td>
                                </tr>
                            @endforelse
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $payments->links() }}
        @endif
    </div>
</x-layouts.app>
