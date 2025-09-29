@extends('layouts.admin')

@section('title', 'Create Quotation')
@section('page-title', 'Create New Quotation')
@section('page-description', 'Create a detailed quotation for a customer')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.quotations.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-900">Quotation Details</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.quotations.store') }}" class="p-6" x-data="quotationForm()">
            @csrf

            <!-- Quotation Header -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-1">Customer *</label>
                    <select name="customer_id" id="customer_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('customer_id') border-red-500 @enderror">
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->customer_id }}" {{ old('customer_id') == $customer->customer_id ? 'selected' : '' }}>
                            {{ $customer->display_name }}
                        </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quotation_date" class="block text-sm font-medium text-gray-700 mb-1">Quotation Date *</label>
                    <input type="date" name="quotation_date" id="quotation_date" value="{{ old('quotation_date', now()->format('Y-m-d')) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('quotation_date') border-red-500 @enderror">
                    @error('quotation_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quote Number</label>
                    <input type="text" value="Auto-generated" disabled
                        class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-500">
                </div>
            </div>

            <!-- Items Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Quotation Items</h3>
                    <button type="button" @click="addItem()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add Item
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-lg">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layout</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Discount</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="px-4 py-4">
                                        <select x-model="item.type" @change="updateItemOptions(index)" :name="`items[${index}][type]`" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon">
                                            <option value="">Select Type</option>
                                            <option value="product">Product</option>
                                            <option value="service">Service</option>
                                        </select>
                                    </td>
                                    <td class="px-4 py-4">
                                        <select x-model="item.id" @change="updatePrice(index)" :name="`items[${index}][id]`" required
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon">
                                            <option value="">Select Item</option>
                                            <template x-if="item.type === 'product'">
                                                <template x-for="product in products">
                                                    <option :value="product.product_id" x-text="product.product_name + ' - ₱' + product.base_price"></option>
                                                </template>
                                            </template>
                                            <template x-if="item.type === 'service'">
                                                <template x-for="service in services">
                                                    <option :value="service.service_id" x-text="service.service_name + ' - ₱' + service.base_fee"></option>
                                                </template>
                                            </template>
                                        </select>
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="number" x-model="item.quantity" @input="calculateSubtotal(index)" :name="`items[${index}][quantity]`"
                                            min="1" required class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon">
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="number" x-model="item.price" @input="calculateSubtotal(index)" :name="`items[${index}][price]`"
                                            step="0.01" min="0" required class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon">
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center space-x-2">
                                            <input type="checkbox" x-model="item.layout" @change="calculateSubtotal(index)" :name="`items[${index}][layout]`" 
                                                   class="h-4 w-4 text-maroon focus:ring-maroon border-gray-300 rounded">
                                            <span class="text-xs text-gray-600" x-text="item.layoutPrice > 0 ? '₱' + item.layoutPrice.toFixed(2) : ''"></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="text-center">
                                            <span class="text-sm font-medium text-gray-900" x-text="item.discountAmount > 0 ? '₱' + item.discountAmount.toFixed(2) : '-'"></span>
                                            <div class="text-xs text-gray-500" x-text="item.discountRule ? item.discountRule : ''"></div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="font-medium text-gray-900" x-text="'₱' + item.subtotal.toFixed(2)"></span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-800 transition-colors">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>

                            <tr x-show="items.length === 0">
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-box text-4xl mb-2"></i>
                                    <p>No items added yet. Click "Add Item" to start.</p>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="6" class="px-4 py-3 text-right font-medium text-gray-900">Total Amount:</td>
                                <td class="px-4 py-3 font-bold text-lg text-maroon" x-text="'₱' + totalAmount.toFixed(2)"></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" id="notes" rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('notes') border-red-500 @enderror"
                        placeholder="Additional notes or specifications...">{{ old('notes') }}</textarea>
                    @error('notes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="terms_and_conditions" class="block text-sm font-medium text-gray-700 mb-1">Terms and Conditions</label>
                    <textarea name="terms_and_conditions" id="terms_and_conditions" rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('terms_and_conditions') border-red-500 @enderror"
                        placeholder="Payment terms, delivery conditions, etc...">{{ old('terms_and_conditions', '50% down payment required. Balance payable upon completion. Valid for 30 days.') }}</textarea>
                    @error('terms_and_conditions')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                <a href="{{ route('admin.quotations.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="bg-maroon hover:bg-maroon-dark text-white px-6 py-2 rounded-md transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Create Quotation
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function quotationForm() {
        return {
            items: [],
            totalAmount: 0,
            products: @json($products),
            services: @json($services),
            discountRules: @json($discountRules),

            addItem() {
                this.items.push({
                    type: '',
                    id: '',
                    quantity: 1,
                    price: 0,
                    layout: false,
                    layoutPrice: 0,
                    discountAmount: 0,
                    discountRule: '',
                    subtotal: 0
                });
            },

            removeItem(index) {
                this.items.splice(index, 1);
                this.calculateTotal();
            },

            updateItemOptions(index) {
                this.items[index].id = '';
                this.items[index].price = 0;
                this.items[index].layout = false;
                this.items[index].layoutPrice = 0;
                this.items[index].discountAmount = 0;
                this.items[index].discountRule = '';
                this.calculateSubtotal(index);
            },

            updatePrice(index) {
                const item = this.items[index];
                if (item.type === 'product' && item.id) {
                    const product = this.products.find(p => p.product_id == item.id);
                    if (product) {
                        item.price = product.base_price;
                        item.layoutPrice = product.layout_price || 0;
                    }
                } else if (item.type === 'service' && item.id) {
                    const service = this.services.find(s => s.service_id == item.id);
                    if (service) {
                        item.price = service.base_fee;
                        item.layoutPrice = 0; // Services don't have layout
                    }
                }
                this.calculateSubtotal(index);
            },

            calculateSubtotal(index) {
                const item = this.items[index];
                let subtotal = item.quantity * item.price;
                
                // Add layout price if checked
                if (item.layout && item.layoutPrice > 0) {
                    subtotal += item.layoutPrice;
                }
                
                // Calculate discount based on quantity
                item.discountAmount = this.calculateDiscount(subtotal, item.quantity);
                item.discountRule = this.getDiscountRule(item.quantity);
                
                // Apply discount
                subtotal -= item.discountAmount;
                
                item.subtotal = Math.max(0, subtotal); // Ensure subtotal is not negative
                this.calculateTotal();
            },

            calculateTotal() {
                this.totalAmount = this.items.reduce((sum, item) => sum + item.subtotal, 0);
            },

            calculateDiscount(subtotal, quantity) {
                for (const rule of this.discountRules) {
                    if (quantity >= rule.min_quantity && (rule.max_quantity === null || quantity <= rule.max_quantity)) {
                        if (rule.discount_type === 'percentage') {
                            return subtotal * (rule.discount_percentage / 100);
                        } else {
                            return rule.discount_amount;
                        }
                    }
                }
                
                return 0;
            },
            
            getDiscountRule(quantity) {
                for (const rule of this.discountRules) {
                    if (quantity >= rule.min_quantity && (rule.max_quantity === null || quantity <= rule.max_quantity)) {
                        return rule.rule_name;
                    }
                }
                
                return '';
            },

            init() {
                this.addItem(); // Add first item by default
            }
        }
    }
</script>
@endsection