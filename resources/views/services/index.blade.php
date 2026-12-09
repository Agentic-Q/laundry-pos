@extends('layouts.app')

@section('title', 'Layanan — Laundry POS')

@section('content')
<h2>Layanan</h2>
<div class="card">
    <form method="POST" action="{{ route('services.store') }}">
        @csrf
        <div class="row">
            <div>
                <label for="name">Nama layanan</label>
                <input type="text" name="name" id="name" required placeholder="cth: Cuci Kering">
            </div>
            <div>
                <label for="unit">Satuan</label>
                <select name="unit" id="unit">
                    <option value="kg">per kg</option>
                    <option value="pcs">per pcs</option>
                </select>
            </div>
            <div>
                <label for="price">Harga (Rp)</label>
                <input type="number" name="price" id="price" min="0" step="100" required placeholder="7000">
            </div>
            <div>
                <label for="description">Keterangan</label>
                <input type="text" name="description" id="description" placeholder="opsional">
            </div>
            <div><button class="btn" type="submit">+ Tambah</button></div>
        </div>
    </form>
</div>
<div class="card">
    <table>
        <thead><tr><th>Layanan</th><th>Satuan</th><th>Harga</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($services as $service)
            <tr>
                <td>{{ $service->name }}<br><span class="muted">{{ $service->description }}</span></td>
                <td>{{ $service->unitLabel() }}</td>
                <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                <td>{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td>
                    <form method="POST" action="{{ route('services.toggle', $service) }}">
                        @csrf
                        <button class="btn secondary" type="submit">{{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="muted">Belum ada layanan. Jalankan seeder atau tambah di atas.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div style="margin-top:12px">{{ $services->links() }}</div>
</div>
@endsection
