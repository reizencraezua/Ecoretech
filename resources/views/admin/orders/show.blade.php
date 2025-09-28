@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-title', 'Order #' . $order->order_id)
@section('page-description', 'View detailed information about this job order')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </a>
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-900">Order #{{ $order->order_id }}</h2>
                        <div class="flex items-center space-x-6 text-sm text-gray-600 mt-1">
                            <span><i class="fas fa-calendar mr-1"></i>{{ $order->order_date->format('M d, Y') }}</span>
                            <span><i class="fas fa-flag-checkered mr-1"></i>{{ $order->deadline_date->format('M d, Y') }}</span>
                            <span><i class="fas fa-user mr-1"></i>{{ $order->customer->display_name }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-8">
                    <div class="text-right">
                        <div class="text-2xl font-bold text-gray-900">₱{{ number_format($order->total_amount, 2) }}</div>
                        <div class="text-sm text-gray-600">Total Amount</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xl font-semibold text-gray-700">₱{{ number_format($order->total_paid, 2) }}</div>
                        <div class="text-sm text-gray-600">Total Paid</div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-semibold {{ $order->remaining_balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                            ₱{{ number_format($order->remaining_balance, 2) }}
                        </div>
                        <div class="text-sm text-gray-600">Balance</div>
                    </div>
                    <span class="px-3 py-1 rounded-md text-sm font-medium bg-gray-100 text-gray-800">
                        {{ $order->order_status }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
        <!-- Main Content -->
        <div class="xl:col-span-3 space-y-4">
            <!-- Order Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Order Information</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3">Customer Details</h4>
                                <div class="space-y-2">
                                    <p class="text-gray-900 font-medium">{{ $order->customer->display_name }}</p>
                                    @if($order->customer->business_name)
                                        <p class="text-sm text-gray-600">{{ $order->customer->business_name }}</p>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3">Production Team</h4>
                                <div class="space-y-2">
                                    <p class="text-gray-900 font-medium">{{ $order->employee->full_name }}</p>
                                    @if($order->employee->job)
                                        <p class="text-sm text-gray-600">{{ $order->employee->job->job_title }}</p>
                                    @endif
                                    @if($order->layout_employee_id)
                                        <div class="pt-2 border-t border-gray-100">
                                            <p class="text-sm text-gray-500">Layout Designer</p>
                                            <p class="text-gray-900 font-medium">{{ $order->layoutEmployee->full_name }}</p>
                                            @if($order->layoutEmployee->job)
                                                <p class="text-sm text-gray-600">{{ $order->layoutEmployee->job->job_title }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3">Timeline</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Order Date</span>
                                        <span class="text-sm font-medium text-gray-900">{{ $order->order_date->format('M d, Y') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Deadline</span>
                                        <span class="text-sm font-medium text-gray-900">{{ $order->deadline_date->format('M d, Y') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Days Remaining</span>
                                        <span class="text-sm font-medium {{ $order->deadline_date->diffInDays(now()) < 0 ? 'text-red-600' : 
                                           ($order->deadline_date->diffInDays(now()) <= 3 ? 'text-yellow-600' : 'text-gray-900') }}">
                                            {{ max(0, $order->deadline_date->diffInDays(now())) }} days
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-3">Order Summary</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Items</span>
                                        <span class="text-sm font-medium text-gray-900">{{ $order->details->count() }} items</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">Payment Progress</span>
                                        <span class="text-sm font-medium text-gray-900">
                                            {{ $order->total_amount > 0 ? round(($order->total_paid / $order->total_amount) * 100) : 0 }}%
                                        </span>
                                    </div>
                                    <div class="pt-2 border-t border-gray-100">
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-gray-600 h-2 rounded-full" style="width: {{ $order->total_amount > 0 ? round(($order->total_paid / $order->total_amount) * 100) : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Order Items</h3>
                        <div class="flex items-center space-x-6 text-sm text-gray-600">
                            <span>{{ $order->details->count() }} items</span>
                            <span>₱{{ number_format($order->details->sum('subtotal'), 2) }} subtotal</span>
                            @if($order->layout_design_fee > 0)
                            <span>₱{{ number_format($order->layout_design_fee, 2) }} layout fee</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Discount</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($order->details as $detail)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        {{ $detail->item_type === 'product' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                        {{ ucfirst($detail->item_type) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $detail->item_type === 'product' ? $detail->product->product_name : $detail->service->service_name }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $detail->quantity }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $detail->unit }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $detail->size }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₱{{ number_format($detail->unit_price, 2) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">₱{{ number_format($detail->discount, 2) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">₱{{ number_format($detail->subtotal, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-box text-4xl mb-2"></i>
                                    <p>No items found for this order.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr class="border-t border-gray-200">
                                <td colspan="7" class="px-4 py-2 text-sm text-gray-600 text-right">Items Total:</td>
                                <td class="px-4 py-2 text-sm font-medium text-gray-900">₱{{ number_format($order->details->sum('subtotal'), 2) }}</td>
                            </tr>
                            @if($order->layout_design_fee > 0)
                            <tr class="border-t border-gray-200">
                                <td colspan="7" class="px-4 py-2 text-sm text-gray-600 text-right">Layout Design Fee:</td>
                                <td class="px-4 py-2 text-sm font-medium text-gray-900">₱{{ number_format($order->layout_design_fee, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="bg-maroon text-white">
                                <td colspan="7" class="px-4 py-4 text-right font-semibold text-lg">TOTAL AMOUNT:</td>
                                <td class="px-4 py-4 font-bold text-xl">₱{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Order Status -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">Order Status</h3>
                </div>
                <div class="p-4">
                    <div class="space-y-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900 mb-1">{{ $order->order_status }}</div>
                            <div class="text-sm text-gray-600">Current Status</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-semibold text-gray-900 mb-1">{{ $order->details->count() }}</div>
                            <div class="text-sm text-gray-600">Total Items</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-semibold text-gray-900 mb-1">
                                {{ $order->total_amount > 0 ? round(($order->total_paid / $order->total_amount) * 100) : 0 }}%
                            </div>
                            <div class="text-sm text-gray-600">Payment Complete</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">Actions</h3>
                </div>
                <div class="p-4 space-y-3">
                    <a href="{{ route('admin.orders.edit', $order) }}" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-900 px-3 py-2 rounded text-sm transition-colors inline-flex items-center justify-center">
                        Edit Order
                    </a>
                    <a href="{{ route('admin.payments.create', ['order_id' => $order->order_id]) }}" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-900 px-3 py-2 rounded text-sm transition-colors inline-flex items-center justify-center">
                        Add Payment
                    </a>
                    <a href="{{ route('admin.deliveries.create', ['order_id' => $order->order_id]) }}" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-900 px-3 py-2 rounded text-sm transition-colors inline-flex items-center justify-center">
                        Add Delivery
                    </a>
                    @if($order->order_status !== 'Completed' && $order->order_status !== 'Cancelled')
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="w-full">
                        @csrf
                        @method('PATCH')
                        <select name="order_status" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-gray-500 focus:border-gray-500">
                            <option value="">Update Status</option>
                            <option value="On-Process">On-Process</option>
                            <option value="Designing">Designing</option>
                            <option value="Production">Production</option>
                            <option value="For Releasing">For Releasing</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Activity History -->
            @if($order->payments->count() > 0 || $order->deliveries->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">Activity History</h3>
                </div>
                <div class="p-4">
                    <div class="space-y-4 max-h-80 overflow-y-auto">
                        @foreach($order->payments as $payment)
                        <div class="border-l-2 border-gray-200 pl-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Payment: ₱{{ number_format($payment->amount_paid, 2) }}</p>
                                    <p class="text-xs text-gray-500">{{ $payment->payment_date->format('M d, Y') }} • {{ $payment->payment_method }}</p>
                                </div>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $payment->payment_term }}</span>
                            </div>
                            @if($payment->remarks)
                                <p class="text-xs text-gray-600 mt-1">{{ $payment->remarks }}</p>
                            @endif
                        </div>
                        @endforeach
                        
                        @foreach($order->deliveries as $delivery)
                        <div class="border-l-2 border-gray-200 pl-3">
                            <p class="text-sm font-medium text-gray-900">Delivery: {{ $delivery->delivery_status }}</p>
                            <p class="text-xs text-gray-500">{{ $delivery->delivery_date->format('M d, Y') }} • {{ $delivery->delivery_address }}</p>
                            @if($delivery->delivery_notes)
                                <p class="text-xs text-gray-600 mt-1">{{ $delivery->delivery_notes }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
