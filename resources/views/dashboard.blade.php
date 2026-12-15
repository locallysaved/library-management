<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Informācijas panelis</h2>
    </x-slot>

    <x-staff-tabs />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            @if ($stats)
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @foreach ($stats as $label => $value)
                        <div class="bg-white shadow sm:rounded-lg p-5">
                            <div class="text-sm text-gray-500">{{ $label }}</div>
                            <div class="mt-1 text-3xl font-semibold {{ $label === 'Nokavēti' && $value > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ number_format($value) }}</div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('staff.loans.index') }}" class="inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Atvērt izsniegšanu</a>
            @else
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Manās izņemtās grāmatas</h3>
                        <a href="{{ route('catalog') }}" class="text-sm text-indigo-600 hover:underline">Meklēt katalogā →</a>
                    </div>
                    @if ($current->isEmpty())
                        <p class="text-sm text-gray-500">Jums nav izņemtu grāmatu.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-gray-500 border-b">
                                    <tr><th class="py-2 pr-4">Nosaukums</th><th class="py-2 pr-4">Autors</th><th class="py-2 pr-4">Izsniegts</th><th class="py-2 pr-4">Termiņš</th><th class="py-2">Statuss</th></tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach ($current as $book)
                                        <tr>
                                            <td class="py-2 pr-4 font-medium text-gray-900">{{ $book->book_name }}</td>
                                            <td class="py-2 pr-4">{{ $book->book_author }}</td>
                                            <td class="py-2 pr-4">{{ $book->issued_at ? $book->issued_at->format('d.m.Y') : '—' }}</td>
                                            <td class="py-2 pr-4">{{ $book->due_date->format('d.m.Y') }}</td>
                                            <td class="py-2">
                                                @if ($book->isOverdue())
                                                    <span class="rounded bg-red-100 px-2 py-0.5 text-red-700">Nokavēts</span>
                                                @else
                                                    <span class="rounded bg-green-100 px-2 py-0.5 text-green-700">Izsniegts</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Iepriekš izņemtās grāmatas</h3>
                    @if ($history->isEmpty())
                        <p class="text-sm text-gray-500">Vēl nekas nav atdots.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-gray-500 border-b">
                                    <tr><th class="py-2 pr-4">Nosaukums</th><th class="py-2 pr-4">Izsniegts</th><th class="py-2 pr-4">Atdots</th><th class="py-2">Atdots filiālē</th></tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach ($history as $h)
                                        <tr>
                                            <td class="py-2 pr-4 font-medium text-gray-900">{{ optional($h->book)->book_name }}</td>
                                            <td class="py-2 pr-4">{{ $h->issued_at ? $h->issued_at->format('d.m.Y') : '—' }}</td>
                                            <td class="py-2 pr-4">{{ $h->returned_at->format('d.m.Y') }}</td>
                                            <td class="py-2">{{ optional($h->returnedBranch)->location }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">{{ $history->links() }}</div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
