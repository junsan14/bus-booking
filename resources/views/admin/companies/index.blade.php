
@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-xl font-bold mb-4">Bus Companies</h1>

    <a href="{{ route('companies.create') }}" class="underline">Add Company</a>

    <ul class="mt-4">
        @foreach($companies as $company)
            <li>{{ $company->name }} - {{ $company->phone }}</li>
        @endforeach
    </ul>
</div>
@endsection
