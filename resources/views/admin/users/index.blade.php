<x-app-layout>
    <x-slot name="header"><h2 class="title">Users</h2></x-slot>
    <x-staff-tabs />
    <div class="page">
        <x-flash />
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="search" name="q" value="{{ $q }}" placeholder="Name or email" class="field min-w-[16rem]">
            <button class="btn btn-dark">Search</button>
        </form>
        <div class="card overflow-x-auto">
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Member since</th><th>Role</th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="font-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->account_created->format('d.m.Y') }}</td>
                            <td>
                                @if ($user->is(auth()->user()))
                                    <span class="badge bg-amber-100 text-amber-800">{{ optional($roles->firstWhere('id', $user->role_id))->role_name }} (you)</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role_id" class="field">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}" @selected($user->role_id == $role->id)>{{ $role->role_name }}</option>
                                      s      @endforeach
                                        </select>
                                        <button class="btn btn-dark btn-sm">Save</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</x-app-layout>