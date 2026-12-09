<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('customer')->latest();
        if ($request->filled('status') && in_array($request->status, Order::STATUSES, true)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('code', 'like', "%{$q}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        return view('orders.index', [
            'orders' => $query->paginate(20)->withQueryString(),
            'status' => $request->status,
            'q' => $request->q,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'items.service', 'payments']);

        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', Order::STATUSES)],
        ]);
        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Status order '.$order->code.' diubah menjadi '.$order->statusLabel().'.');
    }

    public function addPayment(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:100'],
            'method' => ['required', 'in:cash,qris,transfer'],
        ]);
        // Never record more than the outstanding balance; the rest is change.
        $recorded = min((float) $data['amount'], $order->balance);
        $order->payments()->create([
            'amount' => $recorded,
            'method' => $data['method'],
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran Rp '.number_format($recorded, 0, ',', '.').' dicatat.');
    }

    public function receipt(Order $order): View
    {
        $order->load(['customer', 'items.service', 'payments']);

        return view('orders.receipt', compact('order'));
    }
}
