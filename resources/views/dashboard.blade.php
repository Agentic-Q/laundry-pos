@extends('layouts.app')

@section('title', 'Dashboard — Laundry POS')

@section('content')
<h2>Dashboard</h2>
<div class="grid">
    <div class="card stat"><span>Order hari ini</span><b>{{ $todayOrders }}</b></div>
    <div class="card stat"><span>Pemasukan hari ini</span><b>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</b></div>
    <div class="card stat"><span>Order aktif</span><b>{{ $activeOrders }}</b></div>
    <div class="card stat"><span>Siap diambil</span><b>{{ $readyOrders }}</b></div>
</div>

<div class="card">
    <h2>Order terbaru</h2>
    @if ($recentOrders->isEmpty())
        <p class="muted">Belum ada order. <a href="{{ route('pos.index') }}">Buat order pertama di Kasir →</a></p>
    @else
    <table>
        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Status</th><th>Total</th><th></th></tr></thead>
        <tbody>
        @foreach ($recentOrders as $order)
            <tr>
                <td><a href="{{ route('orders.show', $order) }}">{{ $order->code }}</a></td>
                <td>{{ $order->customer->name }}</td>
                <td><span class="badge {{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td class="muted">{{ $order->created_at->diffForHumans() }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
