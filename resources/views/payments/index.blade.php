<x-layouts.app title="Daily Collection Report">
    @php
        // 3000.00 shows as 3000, while 1250.50 keeps its centavos.
        $money = fn ($value) => str_replace('.00', '', number_format((float) $value, 2, '.', ''));
    @endphp

    <div class="flex flex-col gap-5">
        <h1 class="text-3xl font-semibold tracking-tight">Daily Collection Report</h1>

        <form method="GET" action="{{ route('daily-collection.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex flex-col gap-1">
                <label for="date" class="text-sm font-medium">Date</label>
                <input id="date" name="date" type="date" value="{{ old('date', $date) }}" required
                    class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100">
            </div>
            <button type="submit"
                class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">
                Generate
            </button>
        </form>

        @error('date')
            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror

        @if ($payments !== null)
            @if ($payments->isEmpty())
                <p>No payments were received on this date.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="border-collapse bg-white text-left text-sm dark:bg-stone-900">
                        <thead>
                            <tr>
                                @foreach (['TIME', 'DEBTOR NAME', 'AMOUNT', 'PAYMENT ALLOCATION'] as $heading)
                                    <th scope="col" class="border border-stone-400 px-3 py-2 font-semibold">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                @php
                                    $allocations = $payment->paidPaymentSchedules
                                        ->sortBy(fn ($allocation) => $allocation->paymentSchedule->date);

                                    $names = $allocations
                                        ->map(fn ($allocation) => $allocation->paymentSchedule->loan->debtor)
                                        ->unique('id')
                                        ->map(fn ($debtor) => $debtor->fname.' '.$debtor->lname)
                                        ->join(', ') ?: $payment->payor;
                                @endphp
                                <tr>
                                    <td class="whitespace-nowrap border border-stone-400 px-3 py-2">{{ $payment->paid_at->format('g:i A') }}</td>
                                    <td class="border border-stone-400 px-3 py-2">{{ Str::upper($names) }}</td>
                                    <td class="border border-stone-400 px-3 py-2">{{ $money($payment->amount) }}</td>
                                    <td class="whitespace-nowrap border border-stone-400 px-3 py-2">
                                        @forelse ($allocations as $allocation)
                                            <div>
                                                {{ $allocation->paymentSchedule->date->format('M Y') }}
                                                {{ $money($allocation->amount) }}
                                                Bal: {{ $allocation->paymentSchedule->balance === null ? '--' : $money($allocation->paymentSchedule->balance) }}
                                            </div>
                                        @empty
                                            Not allocated
                                        @endforelse
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>
</x-layouts.app>