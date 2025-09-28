<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountRule;
use Illuminate\Http\Request;

class DiscountRuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rules = DiscountRule::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.discount-rules.index', compact('rules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.discount-rules.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rule_name' => 'required|string|max:255',
            'rule_type' => 'required|in:percentage,fixed',
            'rule_value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        DiscountRule::create($validated);

        return redirect()->route('admin.discount-rules.index')
                        ->with('success', 'Discount rule created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DiscountRule $discountRule)
    {
        return view('admin.discount-rules.show', compact('discountRule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DiscountRule $discountRule)
    {
        return view('admin.discount-rules.edit', compact('discountRule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DiscountRule $discountRule)
    {
        $validated = $request->validate([
            'rule_name' => 'required|string|max:255',
            'rule_type' => 'required|in:percentage,fixed',
            'rule_value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $discountRule->update($validated);

        return redirect()->route('admin.discount-rules.index')
                        ->with('success', 'Discount rule updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DiscountRule $discountRule)
    {
        $discountRule->delete();

        return redirect()->route('admin.discount-rules.index')
                        ->with('success', 'Discount rule deleted successfully.');
    }
}
