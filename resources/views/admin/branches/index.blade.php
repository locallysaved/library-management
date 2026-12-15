<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Filiāles</h2></x-slot>
    <x-staff-tabs />
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="POST" action="{{ route('admin.branches.store') }}" class="bg-white shadow sm:rounded-lg p-6 flex flex-wrap gap-3 items-end">
                @csrf
                <div class="flex-1 min-w-[14rem]">
                    <label class="block text-sm text-gray-600">Jauna filiāle (iela / atrašanās vieta)</label>
                    <input type="text" name="location" required maxlength="200" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                </div>
                <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Pievienot filiāli</button>
            </form>

            <div class="bg-white shadow sm:rounded-lg divide-y">
                @foreach ($branches as $branch)
                    <form method="POST" action="{{ route('admin.branches.update', $branch) }}" class="p-4 flex flex-wrap items-center gap-3">
                        @csrf @method('PATCH')
                        <span class="text-gray-400 text-sm w-8">#{{ $branch->id }}</span>
                        <input type="text" name="location" value="{{ $branch->location }}" required maxlength="200" class="flex-1 min-w-[12rem] rounded-md border-gray-300 text-sm">
                        <span class="text-sm text-gray-500">{{ $branch->books_count }} eksemplāri</span>
                        <button class="rounded-md bg-gray-800 px-3 py-1.5 text-sm font-medium text-white hover:bg-gray-700">Pārdēvēt</button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
