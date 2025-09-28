<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountSetting;
use Illuminate\Http\Request;

class DiscountSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = DiscountSetting::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.discount-settings.index', compact('settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.discount-settings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'setting_name' => 'required|string|max:255|unique:discount_settings,setting_name',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        // If this is set as active, deactivate all others
        if ($validated['is_active'] ?? false) {
            DiscountSetting::where('is_active', true)->update(['is_active' => false]);
        }

        DiscountSetting::create($validated);

        return redirect()->route('admin.discount-settings.index')
                        ->with('success', 'Discount setting created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DiscountSetting $discountSetting)
    {
        return view('admin.discount-settings.show', compact('discountSetting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DiscountSetting $discountSetting)
    {
        return view('admin.discount-settings.edit', compact('discountSetting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DiscountSetting $discountSetting)
    {
        $validated = $request->validate([
            'setting_name' => 'required|string|max:255|unique:discount_settings,setting_name,' . $discountSetting->setting_id . ',setting_id',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        // If this is set as active, deactivate all others
        if ($validated['is_active'] ?? false) {
            DiscountSetting::where('is_active', true)
                          ->where('setting_id', '!=', $discountSetting->setting_id)
                          ->update(['is_active' => false]);
        }

        $discountSetting->update($validated);

        return redirect()->route('admin.discount-settings.index')
                        ->with('success', 'Discount setting updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DiscountSetting $discountSetting)
    {
        $discountSetting->delete();

        return redirect()->route('admin.discount-settings.index')
                        ->with('success', 'Discount setting deleted successfully.');
    }
}
