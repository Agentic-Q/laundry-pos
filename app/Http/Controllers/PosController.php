<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();

        return view('pos.index', compact('services', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'new_customer_name' => ['nullable', 'string', 'max:255'],
            'new_customer_phone' => ['nullable', 'string', 'max:50'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => ['required', 'exists:services,id'],
            'items.*.qty' => ['nullable', 'numeric', 'min:0.1'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'in:cash,qris,transfer'],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $customerId = $data['customer_id'];
        if (! $customerId && ! empty($data['new_customer_name'])) {
            $customerId = Customer::create([
                'name' => $data['new_customer_name'],
                'phone' => $data['new_customer_phone'] ?? null,
            ])->id;
        }
        if (! $customerId) {
            return back()->withErrors(['customer_id' => 'Pilih pelanggan atau isi nama pelanggan baru.'])->withInput();
        }

        // The POS form sends one row per service; blank rows mean "not ordered".
        $items = array_values(array_filter(
            $data['items'],
            fn ($item) => ! empty($item['qty']) && (float) $item['qty'] > 0
        ));
        if (empty($items)) {
            return back()->withErrors(['items' => 'Isi jumlah untuk minimal satu layanan.'])->withInput();
        }

        $order = DB::transaction(function () use ($data, $customerId, $items) {
            $count = Order::whereDate('created_at', today())->count() + 1;
            $order = Order::create([
                'code' => 'LND-'.now()->format('Ymd').'-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customerId,
                'status' => 'received',
                'discount' => $data['discount'] ?? 0,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $service = Service::findOrFail($item['service_id']);
                $qty = (float) $item['qty'];
                $order->items()->create([
                    'service_id' => $service->id,
                    'qty' => $qty,
                    'price' => $service->price,
                    'subtotal' => $qty * (float) $service->price,
                ]);
            }

            $amountPaid = (float) ($data['amount_paid'] ?? 0);
            if ($amountPaid > 0) {
                // Record only what the order actually costs; anything above
                // the total is change handed back to the customer.
                $order->payments()->create([
                    'amount' => min($amountPaid, $order->load('items')->total),
                    'method' => $data['payment_method'] ?? 'cash',
                    'paid_at' => now(),
                ]);
            }

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order '.$order->code.' berhasil dibuat.');
    }
}
