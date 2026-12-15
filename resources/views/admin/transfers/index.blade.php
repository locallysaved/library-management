<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Pārvietošanas žurnāls</h2></x-slot>
    <x-staff-tabs />
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-gray-500 border-b"><tr><th class="p-3">Kad</th><th class="p-3">Eksemplārs</th><th class="p-3">Nosaukums</th><th class="p-3">No</th><th class="p-3">Uz</th></tr></thead>
                    <tbody class="divide-y">
                        @forelse ($transfers as $t)
                            <tr>
                                <td class="p-3 whitespace-nowrap">{{ $t->moved_at->format('d.m.Y H:i') }}</td>
                                <td class="p-3 text-gray-500">#{{ $t->book_id }}</td>
                                <td class="p-3 font-medium text-gray-900">{{ optional($t->book)->book_name }}</td>
                                <td class="p-3">{{ optional($t->fromBranch)->location }}</td>
                                <td class="p-3">{{ optional($t->toBranch)->location }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6 text-center text-gray-500">Vēl nav pārvietojumu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transfers->links() }}
        </div>
    </div>
</x-app-layout>
