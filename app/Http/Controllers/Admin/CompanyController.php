<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Category;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::with('category')
            ->where('user_id', auth()->id()) // 👈 фильтр по пользователю
            ->paginate(9);
        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.companies.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'required|image',
            'address' => 'required|string',
            'phone' => 'required|string',
            'price' => 'required|numeric',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_active' => 'required|in:active,inactive',
        ]);

        $path = $request->file('image')->store('companies', 'public');

        Company::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'url' => $request->url,
            'description' => $request->description,
            'image' => $path,
            'address' => $request->address,
            'phone' => $request->phone,
            'price' => $request->price,
            'rating' => $request->rating ?? 0,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('companies.index')
            ->with('success', 'Компания создана успешно');
    }

    public function show(Company $company)
    {
        return view('admin.companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        // защита — нельзя редактировать чужую компанию
        if ($company->user_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();

        return view('admin.companies.edit', compact('company', 'categories'));
    }

    public function update(Request $request, Company $company)
    {
        if ($company->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required',
            'image' => 'nullable|image',
            'address' => 'required|string',
            'phone' => 'required|string',
            'price' => 'required|numeric',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_active' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('companies', 'public');
            $company->image = $path;
        }

        $company->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'url' => $request->url,
            'description' => $request->description,
            'address' => $request->address,
            'phone' => $request->phone,
            'price' => $request->price,
            'rating' => $request->rating ?? 0,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('companies.index')
            ->with('success', 'Company updated successfully');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return back()->with('success', 'Company deleted');
    }
}
