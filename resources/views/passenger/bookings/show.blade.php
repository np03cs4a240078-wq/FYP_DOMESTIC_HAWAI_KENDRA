@extends('passenger.layouts.app')

@section('title', 'Booking '.$booking->reference)

@section('actions')
    <a href="{{ route('bookings.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
        <i class="fa-solid fa-arrow-left mr-1"></i> My bookings
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-6">
            {{-- Ticket --}}
            <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-slate-900 text-white px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="text-[11px] uppercase tracking-wider text-slate-400">Booking reference</div>
                        <div class="text-xl font-mono font-extrabold">{{ $booking->reference }}</div>
                    </div>
                    @include('passenger.partials.status-badge', ['status' => $booking->status])
                </div>
                <div class="p-5">
                    @include('passenger.partials.flight-summary', ['flight' => $booking->flight, 'travelDate' => $booking->travel_date])
                </div>
                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 px-5 py-4 bg-slate-50 border-t border-slate-100 text-sm">
                    <div><dt class="text-xs text-slate-500">Passengers</dt><dd class="font-semibold">{{ $booking->passengers }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Contact</dt><dd class="font-semibold truncate">{{ $booking->contact_name }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Phone</dt><dd class="font-semibold">{{ $booking->contact_phone }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Booked on</dt><dd class="font-semibold">{{ $booking->created_at->format('d M Y') }}</dd></div>
                </dl>
            </section>

            {{-- Payments --}}
            <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h2 class="font-bold text-slate-900"><i class="fa-solid fa-credit-card text-red-600 mr-1"></i> Payment</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($booking->payments as $payment)
                        <div class="px-5 py-3 flex flex-wrap items-center justify-between gap-3 text-sm">
                            <div>
                                <div class="font-semibold text-slate-800">{{ $payment->methodLabel() }} · NPR {{ number_format($payment->amount) }}</div>
                                <div class="text-xs text-slate-500">
                                    <span class="font-mono">{{ $payment->transaction_id }}</span> · paid {{ $payment->paid_at?->format('d M Y, H:i') }}
                                    @if ($payment->refunded_at) · refunded {{ $payment->refunded_at->format('d M Y, H:i') }} @endif
                                </div>
                            </div>
                            @include('passenger.partials.status-badge', ['status' => $payment->status])
                        </div>
                    @empty
                        <p class="px-5 py-4 text-sm text-slate-500">
                            {{ $booking->isCancelled() ? 'This booking was cancelled before payment.' : 'Not paid yet.' }}
                        </p>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- Summary + actions --}}
        <aside class="space-y-6">
            <section class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <h2 class="font-bold text-slate-900 mb-4"><i class="fa-solid fa-receipt text-red-600 mr-1"></i> Fare</h2>
                <dl class="text-sm space-y-2">
                    <div class="flex justify-between"><dt class="text-slate-500">Fare per passenger</dt><dd class="font-semibold">NPR {{ number_format(intdiv($booking->total_amount, max(1, $booking->passengers))) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Passengers</dt><dd class="font-semibold">× {{ $booking->passengers }}</dd></div>
                </dl>
                <div class="mt-4 pt-4 border-t border-slate-100 flex justify-between items-baseline">
                    <span class="text-sm font-semibold text-slate-700">Total</span>
                    <span class="text-2xl font-extrabold text-red-600">NPR {{ number_format($booking->total_amount) }}</span>
                </div>
            </section>

            @if ($booking->canBeChanged())
                <section class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-3">
                    <h2 class="font-bold text-slate-900"><i class="fa-solid fa-gear text-red-600 mr-1"></i> Manage booking</h2>
                    @if ($booking->canBePaid())
                        <a href="{{ route('payments.create', $booking) }}" class="block text-center px-4 py-2.5 rounded-xl text-sm font-bold bg-red-600 hover:bg-red-700 text-white transition">
                            <i class="fa-solid fa-credit-card mr-1"></i> Pay now
                        </a>
                    @endif
                    <a href="{{ route('bookings.edit', $booking) }}" class="block text-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                        <i class="fa-solid fa-pen mr-1"></i> Modify booking
                    </a>
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                          onsubmit="return confirm('Cancel booking {{ $booking->reference }}?{{ $booking->isPending() ? '' : ' Your payment will be refunded.' }}')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl text-sm font-semibold border border-red-200 text-red-700 hover:bg-red-50 transition">
                            <i class="fa-solid fa-ban mr-1"></i> Cancel booking
                        </button>
                    </form>
                </section>
            @elseif ($booking->isCancelled())
                <p class="text-sm text-slate-500 bg-white border border-slate-200 rounded-2xl p-5">
                    Cancelled on {{ $booking->cancelled_at?->format('d M Y, H:i') }}.
                </p>
            @else
                <p class="text-sm text-slate-500 bg-white border border-slate-200 rounded-2xl p-5">This flight has departed.</p>
            @endif
        </aside>
    </div>
@endsection
