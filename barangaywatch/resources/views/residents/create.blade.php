@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Add Resident</h1>

<form action="{{ route('residents.store') }}" method="POST" class="bg-white shadow p-6 rounded-lg">
    @csrf

    <div class="mb-4">
        <label class="block mb-1 font-semibold">First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}" class="w-full border rounded px-3 py-2" required>
        @error('first_name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-semibold">Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full border rounded px-3 py-2" required>
        @error('last_name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-semibold">Contact</label>
        <input type="text" name="contact" value="{{ old('contact') }}" class="w-full border rounded px-3 py-2">
        @error('contact')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-semibold">Address</label>
        <input type="text" name="address" value="{{ old('address') }}" class="w-full border rounded px-3 py-2" required>
        @error('address')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
        Save
    </button>
</form>
@endsection
