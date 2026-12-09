<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $order->code }}</title>
    <style>
        body { font-family: monospace, system-ui, sans-serif; max-width: 320px; margin: 0 auto; padding: 16px; color: #111; }
        h1 { font-size: 18px; text-align: center; }
        .center { text-align: center; }
        hr { border: none; border-top: 1px dashed #999; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        td { padding: 3px 0; vertical-align: top; }
        .right { text-align: right; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <h1>🧺 LAUNDRY POS</h1>
    <p class="center">Struk Order</p>
    <hr>
    <p>Kode: <b>{{ $order->code }}</b><br>
    Pelanggan: {{ $order->customer->name }}<br>
    Tanggal: {{ $order->created_at->format('d M Y H:i') }}<br>
    Status: {{ $order->statusLabel() }}</p>
    <hr>
    <table>
        @foreach ($order->items as $item)
        <tr>
            <td>{{ $item->service->name }}<br><span style="color:#555">{{ rtrim(rtrim(number_format($item->qty, 2), '0'), '.') }} {{ $item->service->unit }} × Rp {{ number_format($item->price, 0, ',', '.') }}</span></td>
            <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    <hr>
    <table>
        <tr><td>Subtotal</td><td class="right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
        <tr><td>Diskon</td><td class="right">Rp {{ number_format($order->discount, 0, ',', '.') }}</td></tr>
        <tr><td><b>Total</b></td><td class="right"><b>Rp {{ number_format($order->total, 0, ',', '.') }}</b></td></tr>
        <tr><td>Dibayar</td><td class="right">Rp {{ number_format($order->paid, 0, ',', '.') }}</td></tr>
        <tr><td>Sisa</td><td class="right">Rp {{ number_format($order->balance, 0, ',', '.') }}</td></tr>
    </table>
    <hr>
    <p class="center">Terima kasih 🙏</p>
    <p class="center"><button onclick="window.print()" style="padding:8px 16px">🖨️ Cetak</button></p>
</body>
</html>
