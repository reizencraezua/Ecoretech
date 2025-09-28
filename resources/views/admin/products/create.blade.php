@extends('layouts.admin')

@section('title', 'Add Product')
@section('page-title', 'Add New Product')
@section('page-description', 'Add a new product to your catalog')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-900">Product Information</h2>
            </div>
        </div>
        
        <form method="POST" action="{{ route('admin.products.store') }}" class="p-6">
            @csrf
            
            <!-- Product Details -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-200 pb-2">Product Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="product_name" class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                        <input type="text" name="product_name" id="product_name" value="{{ old('product_name') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('product_name') border-red-500 @enderror"
                               placeholder="Enter product name">
                        @error('product_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="base_price" class="block text-sm font-medium text-gray-700 mb-1">Base Price *</label>
                        <input type="number" name="base_price" id="base_price" value="{{ old('base_price') }}" required step="0.01" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('base_price') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('base_price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="layout_price" class="block text-sm font-medium text-gray-700 mb-1">Layout Price</label>
                        <input type="number" name="layout_price" id="layout_price" value="{{ old('layout_price', 0) }}" step="0.01" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('layout_price') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('layout_price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="product_description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="product_description" id="product_description" rows="4" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('product_description') border-red-500 @enderror"
                                  placeholder="Detailed description of the product, materials, specifications, etc...">{{ old('product_description') }}</textarea>
                        @error('product_description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Category and Classification -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-200 pb-2">Category & Classification</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category_id" id="category_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('category_id') border-red-500 @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->category_id }}" {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="size_id" class="block text-sm font-medium text-gray-700 mb-1">Size</label>
                        <select name="size_id" id="size_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('size_id') border-red-500 @enderror">
                            <option value="">Select Size</option>
                            @foreach($sizes as $size)
                                <option value="{{ $size->size_id }}" {{ old('size_id') == $size->size_id ? 'selected' : '' }}>
                                    {{ $size->size_name }} {{ $size->size_value ? '(' . $size->size_value . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('size_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="unit_id" class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                        <select name="unit_id" id="unit_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('unit_id') border-red-500 @enderror">
                            <option value="">Select Unit</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->unit_id }}" {{ old('unit_id') == $unit->unit_id ? 'selected' : '' }}>
                                    {{ $unit->unit_name }} {{ $unit->unit_code ? '(' . $unit->unit_code . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('unit_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Discount Settings -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-200 pb-2">Discount Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="discount_type" class="block text-sm font-medium text-gray-700 mb-1">Discount Type *</label>
                        <select name="discount_type" id="discount_type" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('discount_type') border-red-500 @enderror"
                                onchange="toggleDiscountInput()">
                            <option value="">Select Type</option>
                            <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                        </select>
                        @error('discount_type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="percentage-field" style="display: none;">
                        <label for="discount_percentage" class="block text-sm font-medium text-gray-700 mb-1">Discount Percentage</label>
                        <div class="relative">
                            <input type="number" name="discount_percentage" id="discount_percentage" value="{{ old('discount_percentage', 0) }}" 
                                   step="0.01" min="0" max="100"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('discount_percentage') border-red-500 @enderror"
                                   placeholder="0.00">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">%</span>
                            </div>
                        </div>
                        @error('discount_percentage')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="fixed-field" style="display: none;">
                        <label for="discount_amount" class="block text-sm font-medium text-gray-700 mb-1">Discount Amount</label>
                        <div class="relative">
                            <input type="number" name="discount_amount" id="discount_amount" value="{{ old('discount_amount', 0) }}" 
                                   step="0.01" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('discount_amount') border-red-500 @enderror"
                                   placeholder="0.00">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">₱</span>
                            </div>
                        </div>
                        @error('discount_amount')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Pricing Guidelines -->
            <div class="mb-8 bg-blue-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-900 mb-2">Pricing Guidelines</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-700">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-lightbulb"></i>
                        <span>Base price is the standard unit price</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-percentage"></i>
                        <span>Discounts will be applied during order creation</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-calculator"></i>
                        <span>VAT (12%) will be calculated automatically</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-tags"></i>
                        <span>Consider materials and labor costs</span>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="bg-maroon hover:bg-maroon-dark text-white px-6 py-2 rounded-md transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Save Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleDiscountInput() {
    const type = document.getElementById('discount_type').value;
    const percentageField = document.getElementById('percentage-field');
    const fixedField = document.getElementById('fixed-field');
    
    if (type === 'percentage') {
        percentageField.style.display = 'block';
        fixedField.style.display = 'none';
        document.getElementById('discount_percentage').required = true;
        document.getElementById('discount_amount').required = false;
    } else if (type === 'fixed') {
        percentageField.style.display = 'none';
        fixedField.style.display = 'block';
        document.getElementById('discount_percentage').required = false;
        document.getElementById('discount_amount').required = true;
    } else {
        percentageField.style.display = 'none';
        fixedField.style.display = 'none';
        document.getElementById('discount_percentage').required = false;
        document.getElementById('discount_amount').required = false;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleDiscountInput();
});
</script>
@endsection
