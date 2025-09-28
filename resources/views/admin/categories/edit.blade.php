@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')
@section('page-description', 'Update category information')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-xl font-semibold text-gray-900">Edit Category</h2>
            </div>
        </div>
        
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Category Name -->
                <div>
                    <label for="category_name" class="block text-sm font-medium text-gray-700 mb-2">Category Name *</label>
                    <input type="text" name="category_name" id="category_name" value="{{ old('category_name', $category->category_name) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('category_name') border-red-500 @enderror"
                           placeholder="Enter category name">
                    @error('category_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category Description -->
                <div>
                    <label for="category_description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="category_description" id="category_description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon @error('category_description') border-red-500 @enderror"
                              placeholder="Enter category description">{{ old('category_description', $category->category_description) }}</textarea>
                    @error('category_description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category Color -->
                <div>
                    <label for="category_color" class="block text-sm font-medium text-gray-700 mb-2">Category Color *</label>
                    <div class="flex items-center space-x-4">
                        <input type="color" name="category_color" id="category_color" value="{{ old('category_color', $category->category_color) }}" required
                               class="w-12 h-10 border border-gray-300 rounded-md cursor-pointer @error('category_color') border-red-500 @enderror">
                        <input type="text" value="{{ old('category_color', $category->category_color) }}" 
                               class="w-24 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-maroon focus:border-maroon"
                               readonly>
                    </div>
                    @error('category_color')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Active Status -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-maroon focus:ring-maroon">
                        <span class="ml-2 text-sm text-gray-700">Active</span>
                    </label>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.categories.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-maroon text-white rounded-md hover:bg-maroon-dark transition-colors">
                    <i class="fas fa-save mr-2"></i>Update Category
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('category_color').addEventListener('change', function() {
    this.nextElementSibling.value = this.value;
});
</script>
@endsection
