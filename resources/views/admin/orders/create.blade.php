@extends('layouts.admin')

@section('title', 'Create Job Order')
@section('page-title', 'Create New Job Order')
@section('page-description', 'Create a new job order for a customer')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h2 class="text-xl font-semibold text-gray-900">Create Job Order</h2>
                </div>
                <div class="text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Fill in the details below to create a new job order
                </div>
            </div>
        </div>
        
        <form method="POST" action="{{ route('admin.orders.store') }}" class="p-6" x-data="orderForm()" x-init="init()">
            @csrf
            
            <!-- Order Information Section -->
            <div class="mb-8 bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-clipboard-list mr-2 text-maroon"></i>
                    Order Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">Customer *</label>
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
                        <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-2">Production Employee *</label>
                        <select name="employee_id" id="employee_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('employee_id') border-red-500 @enderror">
                            <option value="">Select Production Employee</option>
                            @foreach($employees as $employee)
                                @if($employee->job && $employee->job->job_title && 
                                    (stripos($employee->job->job_title, 'production') !== false || 
                                     stripos($employee->job->job_title, 'operator') !== false ||
                                     stripos($employee->job->job_title, 'supervisor') !== false ||
                                     stripos($employee->job->job_title, 'manager') !== false))
                                    <option value="{{ $employee->employee_id }}" {{ old('employee_id') == $employee->employee_id ? 'selected' : '' }}>
                                        {{ $employee->full_name }} - {{ $employee->job->job_title }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="order_date" class="block text-sm font-medium text-gray-700 mb-2">Order Date *</label>
                        <input type="date" name="order_date" id="order_date" value="{{ old('order_date', now()->format('Y-m-d')) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('order_date') border-red-500 @enderror">
                        @error('order_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="deadline_date" class="block text-sm font-medium text-gray-700 mb-2">Deadline Date *</label>
                        <input type="date" name="deadline_date" id="deadline_date" value="{{ old('deadline_date') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('deadline_date') border-red-500 @enderror">
                        @error('deadline_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Order Items Section -->
            <div class="mb-8 bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-box mr-2 text-maroon"></i>
                            Order Items
                        </h3>
                        <button type="button" @click="addItem()" class="bg-maroon hover:bg-maroon-dark text-white px-4 py-2 rounded-lg transition-colors inline-flex items-center">
                            <i class="fas fa-plus mr-2"></i>Add Item
                        </button>
                    </div>
                </div>
                <div class="p-6">
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border border-gray-300 rounded-lg">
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
                                        <input type="text" x-model="item.unit" :name="`items[${index}][unit]`" 
                                               class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon"
                                               placeholder="pcs">
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="text" x-model="item.size" :name="`items[${index}][size]`" 
                                               class="w-24 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon"
                                               placeholder="A4">
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="number" x-model="item.price" @input="calculateSubtotal(index)" :name="`items[${index}][price]`" 
                                               step="0.01" min="0" required class="w-32 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon"
                                               placeholder="0.00">
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="number" x-model="item.discount" @input="calculateSubtotal(index)" :name="`items[${index}][discount]`" 
                                               step="0.01" min="0" class="w-24 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon"
                                               placeholder="0.00">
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
                            <!-- Items Summary -->
                            <tr class="border-t border-gray-200">
                                <td colspan="7" class="px-4 py-2 text-sm text-gray-600">
                                    <div class="flex justify-between">
                                        <span>Items: <span class="font-medium" x-text="items.length"></span></span>
                                        <span>Items Total: <span class="font-medium" x-text="'₱' + items.reduce((sum, item) => sum + item.subtotal, 0).toFixed(2)"></span></span>
                                    </div>
                                </td>
                                <td colspan="2" class="px-4 py-2 text-sm text-gray-600">
                                    <div class="text-right">
                                        Layout Fee: <span class="font-medium" x-text="layoutDesign ? '₱' + parseFloat(layoutDesignFee || 0).toFixed(2) : '₱0.00'"></span>
                                    </div>
                                </td>
                            </tr>
                            <!-- Total Amount -->
                            <tr class="bg-maroon text-white">
                                <td colspan="7" class="px-4 py-4 text-right font-semibold text-lg">TOTAL AMOUNT:</td>
                                <td class="px-4 py-4 font-bold text-xl" x-text="'₱' + totalAmount.toFixed(2)"></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                </div>
            </div>

            <!-- Additional Services and Payment Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Additional Services -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-palette mr-2 text-maroon"></i>
                            Additional Services
                        </h3>
                    </div>
                    <div class="p-6">
                    <div class="p-4 bg-gray-50 rounded-lg mb-4">
                        <div class="flex items-center space-x-3 mb-4">
                            <input type="checkbox" name="layout_design" id="layout_design" value="1" 
                                   x-model="layoutDesign" @change="updateTotalWithLayoutDesign()"
                                   class="h-4 w-4 text-maroon focus:ring-maroon border-gray-300 rounded">
                            <div>
                                <label for="layout_design" class="text-sm font-medium text-gray-900 cursor-pointer">
                                    Layout Design Service
                                </label>
                                <p class="text-xs text-gray-500">Professional layout design and formatting</p>
                            </div>
                        </div>
                        
                        <!-- Manual Layout Fee Input -->
                        <div x-show="layoutDesign" x-transition class="mt-4">
                            <label for="layout_design_fee" class="block text-sm font-medium text-gray-700 mb-2">Layout Design Fee (₱)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">₱</span>
                                </div>
                                <input type="number" name="layout_design_fee" id="layout_design_fee" 
                                       x-model="layoutDesignFee" @input="updateTotalWithLayoutDesign()"
                                       step="0.01" min="0" 
                                       class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon"
                                       placeholder="0.00">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Layout Employee Selection -->
                    <div x-show="layoutDesign" x-transition>
                        <label for="layout_employee_id" class="block text-sm font-medium text-gray-700 mb-2">Assign Layout Employee</label>
                        <select name="layout_employee_id" id="layout_employee_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('layout_employee_id') border-red-500 @enderror">
                            <option value="">Select Layout Employee</option>
                            @foreach($employees as $employee)
                                @if($employee->job && $employee->job->job_title && 
                                    (stripos($employee->job->job_title, 'design') !== false || 
                                     stripos($employee->job->job_title, 'graphic') !== false ||
                                     stripos($employee->job->job_title, 'layout') !== false ||
                                     stripos($employee->job->job_title, 'creative') !== false))
                                    <option value="{{ $employee->employee_id }}" {{ old('layout_employee_id') == $employee->employee_id ? 'selected' : '' }}>
                                        {{ $employee->full_name }} - {{ $employee->job->job_title }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('layout_employee_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-credit-card mr-2 text-maroon"></i>
                            Payment Information
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">Optional initial payment</p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Date</label>
                        <input type="date" name="payment[payment_date]" value="{{ now()->format('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                        <select name="payment[payment_method]"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon">
                            <option value="">Select Method</option>
                            <option value="Cash">Cash</option>
                            <option value="GCash">GCash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Check">Check</option>
                            <option value="Credit Card">Credit Card</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Term</label>
                        <select name="payment[payment_term]"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon">
                            <option value="">Select Term</option>
                            <option value="Downpayment">Downpayment</option>
                            <option value="Initial">Initial</option>
                            <option value="Full">Full</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                        <input type="number" step="0.01" min="0" name="payment[amount_paid]"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon"
                               placeholder="0.00">
                    </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                                <textarea name="payment[remarks]" rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon"
                                          placeholder="Optional notes for this payment..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Discount Guidelines -->
            <div class="mb-8 bg-blue-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-900 mb-2">Discount Guidelines</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-700">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-info-circle"></i>
                        <span>12-15% discount for orders of 20+ items</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-info-circle"></i>
                        <span>20-25% discount for bulk orders (1000+ items)</span>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-info-circle mr-1"></i>
                            Review all details before creating the order
                        </div>
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('admin.orders.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-times mr-2"></i>
                                Cancel
                            </a>
                            <button type="submit" class="bg-maroon hover:bg-maroon-dark text-white px-6 py-2 rounded-md transition-colors">
                                <i class="fas fa-save mr-2"></i>
                                Create Job Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function orderForm() {
    return {
        items: [],
        totalAmount: 0,
        layoutDesign: false,
        layoutDesignFee: 0,
        products: @json($products),
        services: @json($services),
        employees: @json($employees),
        
        init() {
            this.calculateTotal();
        },
        
        addItem() {
            this.items.push({
                type: '',
                id: '',
                quantity: 1,
                unit: 'pcs',
                size: '',
                price: 0,
                discount: 0,
                subtotal: 0
            });
            this.calculateTotal();
        },
        
        removeItem(index) {
            this.items.splice(index, 1);
            this.calculateTotal();
        },
        
        updateItemOptions(index) {
            this.items[index].id = '';
            this.items[index].price = 0;
            this.calculateSubtotal(index);
        },
        
        updatePrice(index) {
            const item = this.items[index];
            if (item.type === 'product' && item.id) {
                const product = this.products.find(p => p.product_id == item.id);
                if (product) {
                    item.price = product.base_price;
                }
            } else if (item.type === 'service' && item.id) {
                const service = this.services.find(s => s.service_id == item.id);
                if (service) {
                    item.price = service.base_fee;
                }
            }
            this.calculateSubtotal(index);
        },
        
        calculateSubtotal(index) {
            const item = this.items[index];
            const subtotal = item.quantity * item.price;
            const discount = item.discount || 0;
            item.subtotal = Math.max(0, subtotal - discount);
            this.calculateTotal();
        },
        
        calculateTotal() {
            const itemsTotal = this.items.reduce((sum, item) => sum + item.subtotal, 0);
            const layoutFee = this.layoutDesign ? parseFloat(this.layoutDesignFee || 0) : 0;
            this.totalAmount = itemsTotal + layoutFee;
        },
        
        updateTotalWithLayoutDesign() {
            this.calculateTotal();
            if (this.layoutDesign) {
                this.assignGraphicDesigner();
            } else {
                // If layout is unchecked, clear layout employee field
                const layoutEmployeeSelect = document.getElementById('layout_employee_id');
                if (layoutEmployeeSelect) {
                    layoutEmployeeSelect.value = '';
                }
            }
        },
        
        assignGraphicDesigner() {
            // Find graphic designer employees
            const graphicDesigners = this.employees.filter(emp => 
                emp.job && emp.job.job_title && 
                (emp.job.job_title.toLowerCase().includes('design') || 
                 emp.job.job_title.toLowerCase().includes('graphic') ||
                 emp.job.job_title.toLowerCase().includes('layout') ||
                 emp.job.job_title.toLowerCase().includes('creative'))
            );
            
            if (graphicDesigners.length > 0) {
                // Select the first graphic designer for layout
                const designer = graphicDesigners[0];
                const layoutEmployeeSelect = document.getElementById('layout_employee_id');
                if (layoutEmployeeSelect) {
                    // Check if the option exists in the dropdown
                    const optionExists = Array.from(layoutEmployeeSelect.options).some(option => 
                        option.value == designer.employee_id
                    );
                    if (optionExists) {
                        layoutEmployeeSelect.value = designer.employee_id;
                        // Trigger change event to update any dependent elements
                        layoutEmployeeSelect.dispatchEvent(new Event('change'));
                    }
                }
            }
        },
        
        assignProductionEmployee() {
            // Find production employees
            const productionEmployees = this.employees.filter(emp => 
                emp.job && emp.job.job_title && 
                (emp.job.job_title.toLowerCase().includes('production') || 
                 emp.job.job_title.toLowerCase().includes('operator') ||
                 emp.job.job_title.toLowerCase().includes('supervisor') ||
                 emp.job.job_title.toLowerCase().includes('manager'))
            );
            
            if (productionEmployees.length > 0) {
                // Select the first production employee
                const productionEmp = productionEmployees[0];
                const employeeSelect = document.getElementById('employee_id');
                if (employeeSelect) {
                    // Check if the option exists in the dropdown
                    const optionExists = Array.from(employeeSelect.options).some(option => 
                        option.value == productionEmp.employee_id
                    );
                    if (optionExists) {
                        employeeSelect.value = productionEmp.employee_id;
                        // Trigger change event to update any dependent elements
                        employeeSelect.dispatchEvent(new Event('change'));
                    }
                }
            }
        },
        
        init() {
            this.addItem(); // Add first item by default
            this.assignProductionEmployee(); // Auto-assign production employee
        }
    }
}
</script>
@endsection
