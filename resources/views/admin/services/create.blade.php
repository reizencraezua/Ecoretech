@extends('layouts.admin')

@section('title', 'Add Service')
@section('page-title', 'Add New Service')
@section('page-description', 'Add a new service to your catalog')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.services.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-900">Service Information</h2>
            </div>
        </div>
        
        <form method="POST" action="{{ route('admin.services.store') }}" class="p-6">
            @csrf
            
            <!-- Service Details -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-200 pb-2">Service Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="service_name" class="block text-sm font-medium text-gray-700 mb-1">Service Name *</label>
                        <input type="text" name="service_name" id="service_name" value="{{ old('service_name') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('service_name') border-red-500 @enderror"
                               placeholder="Enter service name">
                        @error('service_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="base_fee" class="block text-sm font-medium text-gray-700 mb-1">Base Fee *</label>
                        <input type="number" name="base_fee" id="base_fee" value="{{ old('base_fee') }}" required step="0.01" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('base_fee') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('base_fee')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="description" rows="4" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('description') border-red-500 @enderror"
                                  placeholder="Detailed description of the service, process, materials, etc...">{{ old('description') }}</textarea>
                        @error('description')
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
                        <span>Base fee is the standard service charge</span>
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
                        <span>Layout price is for design services</span>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                <a href="{{ route('admin.services.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="bg-maroon hover:bg-maroon-dark text-white px-6 py-2 rounded-md transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Save Service
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
