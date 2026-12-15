@if (session('status'))
    <div class="card !border-emerald-600 !bg-emerald-50 p-4 text-sm font-medium text-emerald-900">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="card !border-red-600 !bg-red-50 p-4 text-sm font-medium text-red-900">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
@endif