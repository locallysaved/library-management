@php
    $input = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm';
    $btn = 'rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Izsniegšana</h2>
    </x-slot>

    <x-staff-tabs />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            {{-- Issue a book --}}
            <form method="POST" action="{{ route('staff.loans.store') }}" class="bg-white shadow sm:rounded-lg p-6 grid gap-4 md:grid-cols-4 items-end">
                @csrf
                <div>
                    <label class="block text-sm text-gray-600">Lasītāja e-pasts</label>
                    <input type="email" name="reader_email" value="{{ old('reader_email') }}" required class="{{ $input }}">
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Eksemplāra ID (uz grāmatas etiķetes)</label>
                    <input type="number" name="book_id" value="{{ old('book_id') }}" required min="1" class="{{ $input }}">
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Atdošanas termiņš</label>
                    <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(\App\Models\Book::DEFAULT_LOAN_DAYS)->toDateString()) }}" required class="{{ $input }}">
                </div>
                <button class="{{ $btn }}">Izsniegt grāmatu</button>
            </form>

            {{-- Filters --}}
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <select name="status" class="rounded-md border-gray-300 text-sm">
                    @foreach (['active' => 'Izsniegti', 'overdue' => 'Nokavēti', 'history' => 'Atdotie (vēsture)'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="search" name="q" value="{{ $q }}" placeholder="Lasītājs, nosaukums vai eksemplāra ID" class="rounded-md border-gray-300 text-sm min-w-[16rem]">
                <button class="{{ $btn }}">Filtrēt</button>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                @if ($status === 'history')
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500 border-b">
                            <tr><th class="p-3">Eksemplārs</th><th class="p-3">Nosaukums</th><th class="p-3">Lasītājs</th><th class="p-3">Izsniegts</th><th class="p-3">Atdots</th><th class="p-3">Izsniegts → atdots</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($rows as $h)
                                <tr>
                                    <td class="p-3 text-gray-500">#{{ $h->book_id }}</td>
                                    <td class="p-3 font-medium text-gray-900">{{ optional($h->book)->book_name }}</td>
                                    <td class="p-3">{{ $h->user->name }}<div class="text-xs text-gray-500">{{ $h->user->email }}</div></td>
                                    <td class="p-3">{{ $h->issued_at ? $h->issued_at->format('d.m.Y') : '—' }}</td>
                                    <td class="p-3">{{ $h->returned_at->format('d.m.Y') }}</td>
                                    <td class="p-3">{{ optional($h->issuedBranch)->location }} → {{ optional($h->returnedBranch)->location }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-6 text-center text-gray-500">Nav atdotu izsniegumu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500 border-b">
                            <tr><th class="p-3">Eksemplārs</th><th class="p-3">Nosaukums</th><th class="p-3">Lasītājs</th><th class="p-3">Izsniegts</th><th class="p-3">Termiņš</th><th class="p-3">Atdot filiālē</th></tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($rows as $book)
                                <tr class="{{ $book->isOverdue() ? 'bg-red-50' : '' }}">
                                    <td class="p-3 text-gray-500">#{{ $book->id }}</td>
                                    <td class="p-3 font-medium text-gray-900">{{ $book->book_name }}<div class="text-xs text-gray-500">{{ $book->book_author }}</div></td>
                                    <td class="p-3">{{ $book->borrower->name }}<div class="text-xs text-gray-500">{{ $book->borrower->email }}</div></td>
                                    <td class="p-3">{{ $book->issued_at ? $book->issued_at->format('d.m.Y') : '—' }}</td>
                                    <td class="p-3 {{ $book->isOverdue() ? 'text-red-700 font-medium' : '' }}">{{ $book->due_date->format('d.m.Y') }}</td>
                                    <td class="p-3">
                                        <form method="POST" action="{{ route('staff.loans.return', $book) }}" class="flex gap-2">
                                            @csrf @method('PATCH')
                                            <select name="branch_id" class="rounded-md border-gray-300 text-sm">
                                                @foreach ($branches as $b)
                                                    <option value="{{ $b->id }}" @selected($b->id == $book->branch_id)>{{ $b->location }}</option>
                                                @endforeach
                                            </select>
                                            <button class="rounded-md bg-emerald-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-emerald-500">Atdot</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-6 text-center text-gray-500">Šeit nav izsniegumu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
            {{ $rows->links() }}
        </div>
    </div>
</x-app-layout>
