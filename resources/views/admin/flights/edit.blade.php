@extends('admin.layouts.app')

@section('title', 'Edit flight '.$flight->flight_number)

@section('content')
    <form method="POST" action="{{ route('admin.flights.update', $flight) }}">
        @csrf
        @method('PUT')
        @include('admin.flights._form', ['submit' => 'Save changes'])
    </form>
@endsection
