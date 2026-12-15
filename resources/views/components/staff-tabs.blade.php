@php
    $u = auth()->user();
    $tabs = [];
    if ($u && $u->isStaff()) {
        $tabs[] = ['Izsniegšana', 'staff.loans.index', 'staff/loans*'];
        $tabs[] = ['Grāmatas', 'admin.books.index', 'admin/books*'];
        $tabs[] = ['Pārvietošana', 'admin.transfers.index', 'admin/transfers*'];
    }
    if ($u && $u->hasRole('admin')) {
        $tabs[] = ['Filiāles', 'admin.branches.index', 'admin/branches*'];
        $tabs[] = ['Lietotāji', 'admin.users.index', 'admin/users*'];
    }
@endphp
@if ($tabs)
    <div class="bg-stone-900 shadow-lg">
        <div class="mx-auto flex max-w-7xl gap-2 overflow-x-auto px-4 py-3 text-sm sm:px-6 lg:px-8">
            @foreach ($tabs as [$label, $route, $pattern])
                <a href="{{ route($route) }}" class="whitespace-nowrap rounded-xl px-4 py-2 font-semibold {{ request()->is($pattern) ? 'bg-amber-700 text-white shadow' : 'text-stone-300 hover:bg-stone-700 hover:text-white' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>
@endif