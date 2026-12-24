@extends('passenger.layouts.app')

@section('title', 'My bookings')

@section('actions')
    <a href="{{ route('flights.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition">
        <i class="fa-solid fa-plus mr-1"></i> New booking
    </a>
@endsection

@section('content')
    @php
        $tabs = ['all' => 'All', 'upcoming' => 'Upcoming', 'past' => 'Past', 'cancelled' => 'Cancelled'];
    @endphp

    <div class="flex flex-wrap gap-2">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('bookings.index', ['tab' => $key]) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ $tab === $key ? 'bg-red-600 text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @include('passenger.bookings._table', ['bookings' => $bookings])

        @if ($bookings->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $bookings->links() }}</div>
        @endif
    </section>
@endsection
