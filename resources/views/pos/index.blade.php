@extends('layouts.app')

@section('title', 'Kasir — Laundry POS')

@section('content')
<h2>Kasir (POS) — Order Baru</h2>
<form method="POST" action="{{ route('pos.store') }}" id="pos-form">
    @csrf
    <div class="card">
        <h2>Pelanggan</h2>
        <div class="row">
            <div>
                <label for="customer_id">Pelanggan terdaftar</label>
                <select name="customer_id" id="customer_id">
                    <option value="">— Pilih pelanggan —</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}@if($customer->phone) ({{ $customer->phone }})@endif</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="new_customer_name">Atau pelanggan baru (nama)</label>
                <input type="text" name="new_customer_name" id="new_customer_name" value="{{ old('new_customer_name') }}" placeholder="Nama pelanggan baru">
            </div>
            <div>
                <label for="new_customer_phone">No. HP pelanggan baru</label>
                <input type="text" name="new_customer_phone" id="new_customer_phone" value="{{ old('new_customer_phone') }}" placeholder="08xx">
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Layanan</h2>
        <p class="muted">Isi jumlah untuk layanan yang dipesan (kosongkan = tidak dipesan). Harga per kg / per pcs.</p>
        <table>
            <thead><tr><th>Layanan</th><th>Harga</th><th>Jumlah</th><th class="right">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($services as $i => $service)
                <tr>
                    <td>{{ $service->name }}<br><span class="muted">{{ $service->description }}</span></td>
                    <td>Rp {{ number_format($service->price, 0, ',', '.') }} / {{ $service->unit }}</td>
                    <td style="width:130px">
                        <input type="number" name="items[{{ $i }}][qty]" step="0.1" min="0" value="{{ old('items.'.$i.'.qty') }}" data-price="{{ $service->price }}" class="qty-input" placeholder="0">
                        <input type="hidden" name="items[{{ $i }}][service_id]" value="{{ $service->id }}">
                    </td>
                    <td class="right subtotal">Rp 0</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Pembayaran</h2>
        <div class="row">
            <div>
                <label for="discount">Diskon (Rp)</label>
                <input type="number" name="discount" id="discount" min="0" step="100" value="{{ old('discount', 0) }}">
            </div>
            <div>
                <label for="payment_method">Metode bayar</label>
                <select name="payment_method" id="payment_method">
                    <option value="cash">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>
            <div>
                <label for="amount_paid">Dibayar (Rp, kosongkan bila belum bayar)</label>
                <input type="number" name="amount_paid" id="amount_paid" min="0" step="100" value="{{ old('amount_paid') }}" placeholder="0">
            </div>
        </div>
        <label for="notes">Catatan</label>
        <textarea name="notes" id="notes" rows="2">{{ old('notes') }}</textarea>
        <p style="margin-top:16px;font-size:20px">Total: <b id="grand-total">Rp 0</b></p>
        <button class="btn" type="submit" style="margin-top:12px">✅ Buat Order</button>
    </div>
</form>

<script>
const fmt = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
function recalc() {
    let total = 0;
    document.querySelectorAll('.qty-input').forEach(input => {
        const qty = parseFloat(input.value) || 0;
        const sub = qty * parseFloat(input.dataset.price);
        total += sub;
        input.closest('tr').querySelector('.subtotal').textContent = fmt(sub);
    });
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    document.getElementById('grand-total').textContent = fmt(Math.max(0, total - discount));
}
document.querySelectorAll('.qty-input, #discount').forEach(el => el.addEventListener('input', recalc));
recalc();
</script>
@endsection
