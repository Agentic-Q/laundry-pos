@extends('layouts.app')

@section('title', 'Pelanggan — Laundry POS')

@section('content')
<h2>Pelanggan</h2>
<div class="card">
    <form method="POST" action="{{ route('customers.store') }}">
        @csrf
        <div class="row">
            <div>
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" required placeholder="Nama pelanggan">
            </div>
            <div>
                <label for="phone">No. HP</label>
                <input type="text" name="phone" id="phone" placeholder="08xx">
            </div>
            <div>
                <label for="address">Alamat</label>
                <input type="text" name="address" id="address" placeholder="Alamat">
            </div>
            <div><button class="btn" type="submit">+ Tambah</button></div>
        </div>
    </form>
</div>
<div class="card">
    <table>
        <thead><tr><th>Nama</th><th>No. HP</th><th>Alamat</th><th>Total order</th></tr></thead>
        <tbody>
        @forelse ($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->phone ?? '—' }}</td>
                <td>{{ $customer->address ?? '—' }}</td>
                <td>{{ $customer->orders_count }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">Belum ada pelanggan.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px">{{ $customers->links() }}</div>
</div>
@endsection
