@extends('admin.layouts.app')

@section('title', 'Add flight')

@section('content')
    <form method="POST" action="{{ route('admin.flights.store') }}">
        @csrf
        @include('admin.flights._form', ['submit' => 'Add flight'])
    </form>
@endsection
