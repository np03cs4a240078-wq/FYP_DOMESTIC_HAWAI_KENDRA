@extends('layouts.app')

@section('content')
    <section id="section-landing" class="{{ $errors->any() ? 'hidden' : '' }} space-y-6">
        @include('flights.partials.search-hero')
        @include('flights.partials.results')
        @include('flights.partials.route-fares')
    </section>

    <section id="section-auth" class="{{ $errors->any() ? '' : 'hidden' }} max-w-md mx-auto">
        @include('auth.partials.auth-panel')
    </section>
@endsection
