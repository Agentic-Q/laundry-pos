@extends('layouts.app')

@section('title', 'Order ' . $order->code . ' — Laundry POS')

@section('content')
<h2>Order {{ $order->code }} <span class="badge {{ $order->status }}">{{ $order->statusLabel() }}</span></h2>

<div class="card">
    <p><b>Pelanggan:</b> {{ $order->customer->name }} @if($order->customer->phone) — {{ $order->customer->phone }} @endif</p>
    <p><b>Dibuat:</b> {{ $order->created_at->format('d M Y H:i') }}</p>
    @if($order->notes)<p><b>Catatan:</b> {{ $order->notes }}</p>@endif

    <table style="margin-top:12px">
        <thead><tr><th>Layanan</th><th>Jumlah</th><th>Harga</th><th class="right">Subtotal</th></tr></thead>
        <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->service->name }}</td>
                <td>{{ rtrim(rtrim(number_format($item->qty, 2), '0'), '.') }} {{ $item->service->unit }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <p class="right" style="margin-top:8px">Subtotal: Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
    <p class="right">Diskon: Rp {{ number_format($order->discount, 0, ',', '.') }}</p>
    <p class="right" style="font-size:18px"><b>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</b></p>
    <p class="right">Dibayar: Rp {{ number_format($order->paid, 0, ',', '.') }} — <b>@if($order->is_paid) Lunas @else Sisa: Rp {{ number_format($order->balance, 0, ',', '.') }} @endif</b></p>
</div>

<div class="card">
    <h2>Ubah status</h2>
    <form method="POST" action="{{ route('orders.status', $order) }}">
        @csrf
        <div class="row">
            <div>
                <select name="status">
                    @foreach (\App\Models\Order::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div><button class="btn" type="submit">Simpan status</button></div>
            @if($order->nextStatus())
            <div><span class="muted">Berikutnya: {{ \App\Models\Order::STATUS_LABELS[$order->nextStatus()] }}</span></div>
            @endif
        </div>
    </form>
</div>

@if(!$order->is_paid)
<div class="card">
    <h2>Tambah pembayaran</h2>
    <form method="POST" action="{{ route('orders.payments', $order) }}">
        @csrf
        <div class="row">
            <div>
                <label for="amount">Jumlah (Rp)</label>
                <input type="number" name="amount" id="amount" min="100" step="100" value="{{ (int) $order->balance }}" required>
            </div>
            <div>
                <label for="method">Metode</label>
                <select name="method" id="method">
                    <option value="cash">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>
            <div><button class="btn" type="submit">Catat pembayaran</button></div>
        </div>
    </form>
</div>
@endif

<div class="card">
    <h2>Riwayat pembayaran</h2>
    @if($order->payments->isEmpty())
        <p class="muted">Belum ada pembayaran.</p>
    @else
    <table>
        <thead><tr><th>Tanggal</th><th>Metode</th><th class="right">Jumlah</th></tr></thead>
        <tbody>
        @foreach ($order->payments as $payment)
            <tr>
                <td>{{ $payment->paid_at?->format('d M Y H:i') ?? $payment->created_at->format('d M Y H:i') }}</td>
                <td>{{ $payment->methodLabel() }}</td>
                <td class="right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif
    <a class="btn secondary" href="{{ route('orders.receipt', $order) }}" target="_blank" style="margin-top:12px">🖨️ Cetak struk</a>
</div>
@endsection
