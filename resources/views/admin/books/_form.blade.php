@php
    $input = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm';
@endphp
<div>
    <label class="block text-sm text-gray-600">Nosaukums</label>
    <input type="text" name="book_name" maxlength="100" value="{{ old('book_name', $book->book_name ?? '') }}" required class="{{ $input }}">
</div>
<div>
    <label class="block text-sm text-gray-600">Autors</label>
    <input type="text" name="book_author" maxlength="100" value="{{ old('book_author', $book->book_author ?? '') }}" required class="{{ $input }}">
</div>
<div>
    <label class="block text-sm text-gray-600">Filiāle</label>
    <select name="branch_id" class="{{ $input }}">
        @foreach ($branches as $b)
            <option value="{{ $b->id }}" @selected(old('branch_id', $book->branch_id ?? null) == $b->id)>{{ $b->location }}</option>
        @endforeach
    </select>
</div>
