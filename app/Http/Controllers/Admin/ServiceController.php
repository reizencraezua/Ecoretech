<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Service::query();
        
        // Handle search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('service_name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
        }
        
        // Order by ID and paginate
        $services = $query->orderBy('service_id', 'asc')->paginate(9);
        
        // Preserve search parameters in pagination
        $services->appends($request->only('search'));
        
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::where('is_active', true)->orderBy('category_name')->get();
        $sizes = \App\Models\Size::where('is_active', true)->orderBy('size_name')->get();
        $units = \App\Models\Unit::where('is_active', true)->orderBy('unit_name')->get();
        
        return view('admin.services.create', compact('categories', 'sizes', 'units'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_name' => 'required|string|max:255|unique:services,service_name',
            'base_fee' => 'required|numeric|min:0|max:999999.99',
            'description' => 'nullable|string|max:1000',
        ], [
            'service_name.required' => 'Service name is required.',
            'service_name.unique' => 'A service with this name already exists.',
            'base_fee.required' => 'Base fee is required.',
            'base_fee.numeric' => 'Base fee must be a valid number.',
            'base_fee.min' => 'Base fee cannot be negative.',
            'base_fee.max' => 'Base fee cannot exceed ₱999,999.99.',
            'description.max' => 'Description cannot exceed 1000 characters.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            Service::create([
                'service_name' => $request->service_name,
                'base_fee' => $request->base_fee,
                'layout_price' => $request->layout_price ?? 0,
                'description' => $request->description,
                'category_id' => $request->category_id,
                'size_id' => $request->size_id,
                'unit_id' => $request->unit_id,
                'discount_percentage' => $request->discount_percentage ?? 0,
                'discount_amount' => $request->discount_amount ?? 0,
                'discount_type' => $request->discount_type,
            ]);

            return redirect()->route('admin.services.index')
                           ->with('success', 'Service created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Failed to create service. Please try again.')
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view('admin.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $categories = \App\Models\Category::where('is_active', true)->orderBy('category_name')->get();
        $sizes = \App\Models\Size::where('is_active', true)->orderBy('size_name')->get();
        $units = \App\Models\Unit::where('is_active', true)->orderBy('unit_name')->get();
        
        return view('admin.services.edit', compact('service', 'categories', 'sizes', 'units'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validator = Validator::make($request->all(), [
            'service_name' => 'required|string|max:255|unique:services,service_name,' . $service->service_id . ',service_id',
            'base_fee' => 'required|numeric|min:0|max:999999.99',
            'layout_price' => 'nullable|numeric|min:0|max:999999.99',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'nullable|exists:categories,category_id',
            'size_id' => 'nullable|exists:sizes,size_id',
            'unit_id' => 'nullable|exists:units,unit_id',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_type' => 'required|in:percentage,fixed',
        ], [
            'service_name.required' => 'Service name is required.',
            'service_name.unique' => 'A service with this name already exists.',
            'base_fee.required' => 'Base fee is required.',
            'base_fee.numeric' => 'Base fee must be a valid number.',
            'base_fee.min' => 'Base fee cannot be negative.',
            'base_fee.max' => 'Base fee cannot exceed ₱999,999.99.',
            'description.max' => 'Description cannot exceed 1000 characters.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            $service->update([
                'service_name' => $request->service_name,
                'base_fee' => $request->base_fee,
                'layout_price' => $request->layout_price ?? 0,
                'description' => $request->description,
                'category_id' => $request->category_id,
                'size_id' => $request->size_id,
                'unit_id' => $request->unit_id,
                'discount_percentage' => $request->discount_percentage ?? 0,
                'discount_amount' => $request->discount_amount ?? 0,
                'discount_type' => $request->discount_type,
            ]);

            return redirect()->route('admin.services.index')
                           ->with('success', 'Service updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Failed to update service. Please try again.')
                           ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        try {
            // You might want to check if this service is being used in orders
            // before allowing deletion
            $service->delete();

            return redirect()->route('admin.services.index')
                           ->with('success', 'Service deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Failed to delete service. It may be in use by existing orders.');
        }
    }

    /**
     * Get service data for AJAX requests (optional utility method)
     */
    public function getServiceData($id)
    {
        try {
            $service = Service::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $service
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found'
            ], 404);
        }
    }
}