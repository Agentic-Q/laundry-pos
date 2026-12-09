@extends('layouts.app')

@section('title', 'Order — Laundry POS')

@section('content')
<h2>Order</h2>
<div class="card">
    <form method="GET" action="{{ route('orders.index') }}">
        <div class="row">
            <div>
                <label for="q">Cari kode / pelanggan</label>
                <input type="text" name="q" id="q" value="{{ $q }}" placeholder="LND-... / nama">
            </div>
            <div>
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Order::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div><button class="btn" type="submit">Cari</button></div>
        </div>
    </form>
</div>
<div class="card">
    <table>
        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Status</th><th>Total</th><th>Bayar</th><th>Tanggal</th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td><a href="{{ route('orders.show', $order) }}">{{ $order->code }}</a></td>
                <td>{{ $order->customer->name }}</td>
                <td><span class="badge {{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td>@if($order->is_paid) Lunas @else Rp {{ number_format($order->balance, 0, ',', '.') }} @endif</td>
                <td class="muted">{{ $order->created_at->format('d M Y H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada order yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px">{{ $orders->links() }}</div>
</div>
@endsection
