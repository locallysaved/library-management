<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Pievienot grāmatas</h2></x-slot>
    <x-staff-tabs />
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            <form method="POST" action="{{ route('admin.books.store') }}" class="bg-white shadow sm:rounded-lg p-6 space-y-4">
                @csrf
                @include('admin.books._form')
                <div>
                    <label class="block text-sm text-gray-600">Eksemplāru skaits</label>
                    <input type="number" name="copies" min="1" max="100" value="{{ old('copies', 1) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                    <p class="mt-1 text-xs text-gray-500">Katram eksemplāram tiek piešķirts savs ID (etiķetes numurs).</p>
                </div>
                <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Pievienot</button>
            </form>
        </div>
    </div>
</x-app-layout>
