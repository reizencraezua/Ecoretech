<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $showArchived = $request->boolean('archived');
        $query = $showArchived
            ? Order::onlyTrashed()->with(['customer', 'employee'])
            : Order::with(['customer', 'employee']);

		if ($request->has('status')) {
			$query->where('order_status', $request->status);
		}

		if ($request->has('search')) {
			$search = $request->search;
			$query->whereHas('customer', function($q) use ($search) {
				$q->where('customer_firstname', 'like', "%{$search}%")
				  ->orWhere('customer_lastname', 'like', "%{$search}%")
				  ->orWhere('business_name', 'like', "%{$search}%");
			});
		}

        $orders = $query->latest('order_date')->paginate(15)->appends($request->query());

        return view('admin.orders.index', compact('orders', 'showArchived'));
	}

	public function create()
	{
		$customers = Customer::orderBy('customer_firstname')->get();
		$employees = Employee::with('job')->orderBy('employee_firstname')->get();
		$products = Product::orderBy('product_name')->get();
		$services = Service::orderBy('service_name')->get();

		return view('admin.orders.create', compact('customers', 'employees', 'products', 'services'));
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'customer_id' => 'required|exists:customers,customer_id',
			'employee_id' => 'required|exists:employees,employee_id',
			'layout_employee_id' => 'nullable|exists:employees,employee_id',
			'order_date' => 'required|date',
			'deadline_date' => 'required|date|after:order_date',
			'items' => 'required|array|min:1',
			'items.*.type' => 'required|in:product,service',
			'items.*.id' => 'required|integer',
			'items.*.quantity' => 'required|integer|min:1',
			'items.*.unit' => 'nullable|string',
			'items.*.size' => 'nullable|string',
			'items.*.price' => 'required|numeric|min:0',
			'items.*.discount' => 'nullable|numeric|min:0',
			'layout_design' => 'nullable|boolean',
			'layout_design_fee' => 'nullable|numeric|min:0',
            // optional initial payment
            'payment.payment_date' => 'nullable|date',
            'payment.payment_method' => 'nullable|in:Cash,GCash,Bank Transfer,Check,Credit Card',
            'payment.payment_term' => 'nullable|in:Downpayment,Initial,Full',
            'payment.amount_paid' => 'nullable|numeric|min:0',
            'payment.remarks' => 'nullable|string',
		]);

		$totalAmount = 0;
		
		foreach ($validated['items'] as $item) {
			$subtotal = $item['quantity'] * $item['price'];
			$discount = $item['discount'] ?? 0;
			$totalAmount += $subtotal - $discount;
		}
		
		// Add layout design fee if selected
		if ($validated['layout_design'] ?? false) {
			$totalAmount += $validated['layout_design_fee'] ?? 0;
		}

		$order = Order::create([
			'customer_id' => $validated['customer_id'],
			'employee_id' => $validated['employee_id'],
			'layout_employee_id' => $validated['layout_employee_id'] ?? null,
			'order_date' => $validated['order_date'],
			'deadline_date' => $validated['deadline_date'],
			'order_status' => 'On-Process',
			'total_amount' => $totalAmount,
		]);

		foreach ($validated['items'] as $item) {
			$subtotal = $item['quantity'] * $item['price'];
			$discount = $item['discount'] ?? 0;
			$vat = ($subtotal - $discount) * 0.12;
			

			$order->details()->create([
				'quantity' => $item['quantity'],
				'unit' => $item['unit'],
				'size' => $item['size'],
				'price' => $item['price'],
				'subtotal' => $subtotal,
				'vat' => $vat,
				'discount' => $discount,
				'product_id' => $item['type'] === 'product' ? $item['id'] : null,
				'service_id' => $item['type'] === 'service' ? $item['id'] : null,
			]);
		}

        // Optional initial payment at creation
        if (!empty($validated['payment']['amount_paid'])) {
            $payment = $validated['payment'];
            $totalPaid = (float) $payment['amount_paid'];
            $remaining = max(0, $order->total_amount - $totalPaid);
            $change = $totalPaid > (float) $order->total_amount ? ($totalPaid - (float) $order->total_amount) : 0;

            \App\Models\Payment::create([
                'receipt_number' => 'RCPT-'.now()->format('YmdHis').'-'.$order->order_id,
                'payment_date' => $payment['payment_date'] ?? now()->format('Y-m-d'),
                'payment_method' => $payment['payment_method'] ?? 'Cash',
                'payment_term' => $payment['payment_term'] ?? 'Initial',
                'amount_paid' => $payment['amount_paid'],
                'change' => $change,
                'balance' => $remaining,
                'remarks' => $payment['remarks'] ?? null,
                'order_id' => $order->order_id,
            ]);

            // if ($remaining <= 0) {
            //     $order->update(['order_status' => 'Completed']);
            // }
        }

		return redirect()->route('admin.orders.index')
						->with('success', 'Order created successfully.');
	}

	public function show(Order $order)
	{
		$order->load([
			'customer', 
			'employee.job', 
			'layoutEmployee.job',
			'details.product', 
			'details.service',
			'payments',
			'deliveries'
		]);
		
		return view('admin.orders.show', compact('order'));
	}

	public function edit(Order $order)
	{
		$customers = Customer::orderBy('customer_firstname')->get();
		$employees = Employee::with('job')->orderBy('employee_firstname')->get();
		$products = Product::orderBy('product_name')->get();
		$services = Service::orderBy('service_name')->get();
		$order->load(['details']);

		return view('admin.orders.edit', compact('order', 'customers', 'employees', 'products', 'services'));
	}

	public function update(Request $request, Order $order)
	{
		$validated = $request->validate([
			'customer_id' => 'required|exists:customers,customer_id',
			'employee_id' => 'required|exists:employees,employee_id',
			'layout_employee_id' => 'nullable|exists:employees,employee_id',
			'order_date' => 'required|date',
			'deadline_date' => 'required|date|after:order_date',
			'order_status' => 'required|in:On-Process,Designing,Production,For Releasing,Completed,Cancelled',
			'items' => 'required|array|min:1',
			'items.*.type' => 'required|in:product,service',
			'items.*.id' => 'required|integer',
			'items.*.quantity' => 'required|integer|min:1',
			'items.*.unit' => 'nullable|string',
			'items.*.size' => 'nullable|string',
			'items.*.price' => 'required|numeric|min:0',
			'items.*.discount' => 'nullable|numeric|min:0',
			'layout_design' => 'nullable|boolean',
			'layout_design_fee' => 'nullable|numeric|min:0',
		]);

		$totalAmount = 0;
		
		foreach ($validated['items'] as $item) {
			$subtotal = $item['quantity'] * $item['price'];
			$discount = $item['discount'] ?? 0;
			$totalAmount += $subtotal - $discount;
		}
		
		// Add layout design fee if selected
		if ($validated['layout_design'] ?? false) {
			$totalAmount += $validated['layout_design_fee'] ?? 0;
		}

		$order->update([
			'customer_id' => $validated['customer_id'],
			'employee_id' => $validated['employee_id'],
			'layout_employee_id' => $validated['layout_employee_id'] ?? null,
			'order_date' => $validated['order_date'],
			'deadline_date' => $validated['deadline_date'],
			'order_status' => $validated['order_status'],
			'total_amount' => $totalAmount,
		]);

		// Delete existing order details
		$order->details()->delete();

		// Create new order details
		foreach ($validated['items'] as $item) {
			$subtotal = $item['quantity'] * $item['price'];
			$discount = $item['discount'] ?? 0;
			$vat = ($subtotal - $discount) * 0.12;
			

			$order->details()->create([
				'quantity' => $item['quantity'],
				'unit' => $item['unit'],
				'size' => $item['size'],
				'price' => $item['price'],
				'subtotal' => $subtotal,
				'vat' => $vat,
				'discount' => $discount,
				'product_id' => $item['type'] === 'product' ? $item['id'] : null,
				'service_id' => $item['type'] === 'service' ? $item['id'] : null,
			]);
		}

		return redirect()->route('admin.orders.index')
						->with('success', 'Order updated successfully.');
	}

	public function updateStatus(Request $request, Order $order)
	{
		$validated = $request->validate([
			'order_status' => 'required|in:On-Process,Designing,Production,For Releasing,Completed,Cancelled',
		]);

		$order->update(['order_status' => $validated['order_status']]);

		return back()->with('success', 'Order status updated successfully.');
	}

	public function destroy(Order $order)
	{
		$order->delete();

		return redirect()->route('admin.orders.index')
						->with('success', 'Order deleted successfully.');
	}

    public function archive(Order $order)
    {
        $order->delete();
        return back()->with('success', 'Order archived successfully.');
    }

    public function restore($orderId)
    {
        $order = Order::withTrashed()->findOrFail($orderId);
        $order->restore();
        return back()->with('success', 'Order restored successfully.');
    }
}