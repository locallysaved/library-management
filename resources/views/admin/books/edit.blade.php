<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Rediģēt eksemplāru #{{ $book->id }}</h2></x-slot>
    <x-staff-tabs />
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <form method="POST" action="{{ route('admin.books.update', $book) }}" class="bg-white shadow sm:rounded-lg p-6 space-y-4">
                @csrf @method('PUT')
                @include('admin.books._form')
                <p class="text-xs text-gray-500">Filiāles maiņa pārvieto šo eksemplāru un automātiski tiek ierakstīta pārvietošanas žurnālā.</p>
                @if ($book->isOnLoan())
                    <p class="text-xs text-amber-700">Šis eksemplārs ir izsniegts, tāpēc to nevar pārvietot, kamēr tas nav atdots.</p>
                @endif
                <div class="flex gap-3">
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Saglabāt</button>
                    <a href="{{ route('admin.books.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:underline">Atcelt</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
