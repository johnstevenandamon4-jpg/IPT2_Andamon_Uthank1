<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-200">
                &larr; All debtors
            </a>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight">Debtor Details</h1>
            <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                {{ $debtor->fname }} {{ $debtor->lname }} &middot; Debtor #{{ $debtor->id }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
            <section>
                <h2 class="border-b border-stone-300 pb-2 text-lg font-semibold dark:border-stone-700">Debtor Info</h2>
                <dl class="grid grid-cols-1 gap-x-6 gap-y-4 py-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Last name</dt>
                        <dd class="mt-1 font-medium">{{ $debtor->lname }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">First name</dt>
                        <dd class="mt-1 font-medium">{{ $debtor->fname }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Address</dt>
                        <dd class="mt-1">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Phone</dt>
                        <dd class="mt-1">{{ $debtor->cell_no }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Credit limit</dt>
                        <dd class="mt-1 tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</dd>
                    </div>
                </dl>
            </section>

            <section>
                <div class="flex items-baseline justify-between gap-4 border-b border-stone-300 pb-2 dark:border-stone-700">
                    <h2 class="text-lg font-semibold">Loans</h2>
                    <p class="text-sm text-stone-600 dark:text-stone-400">{{ $loans->count() }} associated</p>
                </div>

                <form method="GET" action="{{ route('debtors.show', $debtor) }}" class="flex flex-wrap items-end justify-end gap-3 py-3">
                    <div class="flex flex-col gap-1">
                        <label for="loan-type" class="text-sm font-medium text-stone-700 dark:text-stone-300">Filter by type</label>
                        <select id="loan-type" name="type"
                            class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100">
                            <option value="">All types</option>
                            @foreach ($loanTypes as $value => $label)
                                <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 dark:bg-teal-600 dark:hover:bg-teal-500">
                        Apply
                    </button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left text-sm">
                        <caption class="sr-only">Loans for {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                        <thead class="border-b border-stone-200 text-xs text-stone-600 dark:border-stone-800 dark:text-stone-400">
                            <tr>
                                <th scope="col" class="py-3 pr-3 font-medium">ID</th>
                                <th scope="col" class="py-3 pr-3 font-medium">Type</th>
                                <th scope="col" class="py-3 pr-3 font-medium">Terms</th>
                                <th scope="col" class="py-3 text-right font-medium">Principal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                            @forelse ($loans as $loan)
                                <tr>
                                    <td class="py-3 pr-3 tabular-nums">
                                        <a href="{{ route('loans.show', $loan) }}" class="font-semibold text-teal-800 hover:underline dark:text-teal-200">
                                            {{ $loan->id }}
                                        </a>
                                    </td>
                                    <td class="py-3 pr-3">{{ ucfirst($loan->type) }}</td>
                                    <td class="py-3 pr-3">{{ $loan->terms }}</td>
                                    <td class="py-3 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-stone-600 dark:text-stone-400">No loans found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
