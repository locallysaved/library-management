<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Grāmatas</h2></x-slot>
    <x-staff-tabs />
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <div class="flex flex-wrap items-end justify-between gap-3">
                <form method="GET" class="flex flex-wrap gap-3 items-end">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Nosaukums vai autors" class="rounded-md border-gray-300 text-sm min-w-[16rem]">
                    <select name="branch" class="rounded-md border-gray-300 text-sm">
                        <option value="">Visas filiāles</option>
                        @foreach ($branches as $b)
                            <option value="{{ $b->id }}" @selected(request('branch') == $b->id)>{{ $b->location }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Filtrēt</button>
                </form>
                <a href="{{ route('admin.books.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">+ Pievienot grāmatas</a>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-gray-500 border-b">
                        <tr><th class="p-3">ID</th><th class="p-3">Nosaukums</th><th class="p-3">Autors</th><th class="p-3">Filiāle</th><th class="p-3">Statuss</th><th class="p-3"></th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($books as $book)
                            <tr>
                                <td class="p-3 text-gray-500">#{{ $book->id }}</td>
                                <td class="p-3 font-medium text-gray-900">{{ $book->book_name }}</td>
                                <td class="p-3">{{ $book->book_author }}</td>
                                <td class="p-3">{{ optional($book->branch)->location }}</td>
                                <td class="p-3">
                                    @if ($book->isOnLoan())
                                        <span class="rounded px-2 py-0.5 {{ $book->isOverdue() ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">Izsniegts · {{ $book->borrower->name }} · termiņš {{ $book->due_date->format('d.m.Y') }}</span>
                                    @else
                                        <span class="rounded bg-green-100 px-2 py-0.5 text-green-700">Pieejams</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap p-3 text-right">
                                    @if (auth()->user()->hasRole('admin'))
                                        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-light btn-sm">Rediģēt</a>
                                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="ml-2 inline" onsubmit="return confirm('Dzēst eksemplāru #{{ $book->id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Dzēst</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6 text-center text-gray-500">Grāmatas nav atrastas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $books->links() }}
        </div>
    </div>
</x-app-layout>
