@extends('passenger.layouts.app')

@section('title', 'Payment history')

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @include('admin.partials.stat-card', [
            'icon' => 'fa-money-bill-wave', 'label' => 'Total paid', 'value' => 'NPR '.number_format($totals['paid']), 'tone' => 'bg-emerald-50 text-emerald-600',
        ])
        @include('admin.partials.stat-card', [
            'icon' => 'fa-rotate-left', 'label' => 'Refunded', 'value' => 'NPR '.number_format($totals['refunded']), 'tone' => 'bg-sky-50 text-sky-600',
        ])
    </section>

    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="text-left font-semibold px-5 py-3">Date</th>
                        <th class="text-left font-semibold px-5 py-3">Transaction</th>
                        <th class="text-left font-semibold px-5 py-3">Booking</th>
                        <th class="text-left font-semibold px-5 py-3">Method</th>
                        <th class="text-right font-semibold px-5 py-3">Amount</th>
                        <th class="text-left font-semibold px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 whitespace-nowrap">{{ $payment->paid_at?->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-slate-600">{{ $payment->transaction_id }}</td>
                            <td class="px-5 py-3">
                                <a href="{{ route('bookings.show', $payment->booking) }}" class="font-mono font-bold text-slate-800 hover:text-red-600">{{ $payment->booking->reference }}</a>
                                <div class="text-xs text-slate-500">{{ $payment->booking->flight->origin }} → {{ $payment->booking->flight->destination }} · {{ $payment->booking->travel_date->format('d M Y') }}</div>
                            </td>
                            <td class="px-5 py-3">{{ $payment->methodLabel() }}</td>
                            <td class="px-5 py-3 text-right tabular-nums whitespace-nowrap">NPR {{ number_format($payment->amount) }}</td>
                            <td class="px-5 py-3">@include('passenger.partials.status-badge', ['status' => $payment->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No payments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $payments->links() }}</div>
        @endif
    </section>
@endsection
