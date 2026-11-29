<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusMail;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $statuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        $payments = ['pending', 'paid', 'refunded'];
        $status = $request->string('status')->toString();
        $payment = $request->string('payment')->toString();
        $search = trim($request->string('q')->toString());

        if (! in_array($status, $statuses, true)) {
            $status = '';
        }

        if (! in_array($payment, $payments, true)) {
            $payment = '';
        }

        $matched = Order::query()->when($search !== '', function ($query) use ($search): void {
            $query->where(function ($query) use ($search): void {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        });

        $statusCounts = (clone $matched)
            ->select('status')
            ->selectRaw('count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $byStatus = (clone $matched)
            ->when($status !== '', fn ($query) => $query->where('status', $status));

        $paymentCounts = (clone $byStatus)
            ->select('payment_status')
            ->selectRaw('count(*) as aggregate')
            ->groupBy('payment_status')
            ->pluck('aggregate', 'payment_status');

        $filtered = (clone $byStatus)
            ->when($payment !== '', fn ($query) => $query->where('payment_status', $payment));

        return view('admin.orders.index', [
            'orders' => (clone $filtered)->with('user')->latest()->paginate(15)->withQueryString(),
            'status' => $status,
            'payment' => $payment,
            'search' => $search,
            'statuses' => $statuses,
            'payments' => $payments,
            'statusCounts' => $statusCounts,
            'paymentCounts' => $paymentCounts,
            'matchedCount' => (int) $statusCounts->sum(),
            'filteredCount' => (clone $filtered)->count(),
            'revenue' => (int) (clone $filtered)->where('status', '!=', 'cancelled')->sum('total'),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.supplier', 'user']);

        return view('admin.orders.show', ['order' => $order]);
    }

    public function invoice(Request $request, Order $order): View|Response
    {
        $order->load(['items.supplier', 'user']);

        if ($request->boolean('download')) {
            return Pdf::loadView('admin.orders.invoice', [
                'order' => $order,
                'autoPrint' => false,
                'isPdf' => true,
            ])->download("invoice-{$order->order_number}.pdf");
        }

        return view('admin.orders.invoice', [
            'order' => $order,
            'autoPrint' => $request->boolean('print'),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'])],
            'payment_status' => ['required', Rule::in(['pending', 'paid', 'refunded'])],
        ]);

        $previousStatus = $order->status;
        $wasCancelled = $previousStatus === 'cancelled';
        $order->update($data);

        if (! $wasCancelled && $order->status === 'cancelled') {
            $order->load('items.variant');
            foreach ($order->items as $item) {
                $item->variant?->increment('stock', $item->quantity);
            }
        }

        if ($previousStatus !== $order->status) {
            Mail::to($order->email)->queue(new OrderStatusMail($order, 'status_updated'));
        }

        return back()->with('status', 'Order updated.');
    }
}
