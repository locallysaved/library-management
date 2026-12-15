@php
    $input = 'rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalogs</h2>
    </x-slot>

    <x-staff-tabs />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" class="bg-white shadow sm:rounded-lg p-4 flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[14rem]">
                    <label class="block text-sm text-gray-600">Nosaukums vai autors</label>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="piem., Blaumanis" class="mt-1 w-full {{ $input }}">
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Filiāle</label>
                    <select name="branch" class="mt-1 {{ $input }}">
                        <option value="">Visas filiāles</option>
                        @foreach ($branches as $b)
                            <option value="{{ $b->id }}" @selected(request('branch') == $b->id)>{{ $b->location }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Meklēt</button>
            </form>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-gray-500 border-b">
                        <tr><th class="p-3">Nosaukums</th><th class="p-3">Autors</th><th class="p-3">Eksemplāri</th><th class="p-3">Pieejami</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($titles as $t)
                            @php $available = $t->copies - $t->on_loan; @endphp
                            <tr>
                                <td class="p-3 font-medium text-gray-900">{{ $t->book_name }}</td>
                                <td class="p-3">{{ $t->book_author }}</td>
                                <td class="p-3">{{ $t->copies }}</td>
                                <td class="p-3">
                                    <span class="rounded px-2 py-0.5 {{ $available > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $available }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-6 text-center text-gray-500">Nekas nav atrasts.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $titles->links() }}
        </div>
    </div>
</x-app-layout>
