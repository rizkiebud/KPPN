<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyInfoController extends Controller
{
    public function index()
    {
        $companyInfo = CompanyInfo::first();

        if (!$companyInfo) {
            return redirect()->route('admin.company-info.create');
        }

        return view('admin.company-info.edit', compact('companyInfo'));
    }

    public function create()
    {
        $companyInfo = CompanyInfo::first();

        if ($companyInfo) {
            return redirect()->route('admin.company-info.edit', $companyInfo->id);
        }

        return view('admin.company-info.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'history' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('images/company', 'public');
        }

        CompanyInfo::create($validated);

        return redirect()->route('admin.company-info.index')
            ->with('success', 'Company information created successfully.');
    }

    public function edit(CompanyInfo $companyInfo)
    {
        return view('admin.company-info.edit', compact('companyInfo'));
    }

    public function update(Request $request, CompanyInfo $companyInfo)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'history' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('logo')) {
            if ($companyInfo->logo) {
                Storage::disk('public')->delete($companyInfo->logo);
            }
            $validated['logo'] = $request->file('logo')->store('images/company', 'public');
        }

        $companyInfo->update($validated);

        return redirect()->route('admin.company-info.index')
            ->with('success', 'Company information updated successfully.');
    }
}
