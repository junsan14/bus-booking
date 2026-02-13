@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-xl font-bold mb-4">Create Company</h1>

    <form method="POST" action="{{ route('companies.store') }}">
        @csrf

        <input type="text" name="name" placeholder="Company Name" class="border p-2 mb-3 w-full">
        <input type="text" name="phone" placeholder="Phone" class="border p-2 mb-3 w-full">

        <button class="bg-black text-white px-4 py-2">Save</button>
    </form>
</div>
@endsection
