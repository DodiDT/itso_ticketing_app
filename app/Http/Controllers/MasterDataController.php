<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Biller;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MasterDataController extends Controller
{
    /**
     * Display master data dashboard.
     */
    public function index(): View
    {
        // Admin authorization is handled by middleware
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'billers' => Biller::count(),
            'transaction_types' => TransactionType::count(),
        ];

        return view('master-data.index', compact('stats'));
    }

    /**
     * Display products.
     */
    public function products(): View
    {
        $products = Product::latest()->paginate(20);
        return view('master-data.products.index', compact('products'));
    }

    /**
     * Store product.
     */
    public function storeProduct(Request $request): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'code' => 'nullable|string|max:50|unique:products,code',
        ]);

        Product::create(array_merge($validated, ['is_active' => true]));

        return redirect()->route('master-data.products')->with('success', 'Product created successfully.');
    }

    /**
     * Update product.
     */
    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'code' => 'nullable|string|max:50|unique:products,code,' . $product->id,
            'is_active' => 'boolean',
        ]);

        $product->update($validated);

        return redirect()->route('master-data.products')->with('success', 'Product updated successfully.');
    }

    /**
     * Delete product.
     */
    public function deleteProduct(Product $product): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $product->delete();
        return redirect()->route('master-data.products')->with('success', 'Product deleted successfully.');
    }

    /**
     * Display categories.
     */
    public function categories(): View
    {
        $categories = Category::latest()->paginate(20);
        return view('master-data.categories.index', compact('categories'));
    }

    /**
     * Store category.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'code' => 'nullable|string|max:50|unique:categories,code',
            'description' => 'nullable|string',
        ]);

        Category::create(array_merge($validated, ['is_active' => true]));

        return redirect()->route('master-data.categories')->with('success', 'Category created successfully.');
    }

    /**
     * Update category.
     */
    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'code' => 'nullable|string|max:50|unique:categories,code,' . $category->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $category->update($validated);

        return redirect()->route('master-data.categories')->with('success', 'Category updated successfully.');
    }

    /**
     * Delete category.
     */
    public function deleteCategory(Category $category): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $category->delete();
        return redirect()->route('master-data.categories')->with('success', 'Category deleted successfully.');
    }

    /**
     * Display billers.
     */
    public function billers(): View
    {
        $billers = Biller::latest()->paginate(20);
        return view('master-data.billers.index', compact('billers'));
    }

    /**
     * Store biller.
     */
    public function storeBiller(Request $request): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:billers,name',
            'code' => 'nullable|string|max:50|unique:billers,code',
            'category' => 'nullable|string|max:255',
        ]);

        Biller::create(array_merge($validated, ['is_active' => true]));

        return redirect()->route('master-data.billers')->with('success', 'Biller created successfully.');
    }

    /**
     * Update biller.
     */
    public function updateBiller(Request $request, Biller $biller): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:billers,name,' . $biller->id,
            'code' => 'nullable|string|max:50|unique:billers,code,' . $biller->id,
            'category' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $biller->update($validated);

        return redirect()->route('master-data.billers')->with('success', 'Biller updated successfully.');
    }

    /**
     * Delete biller.
     */
    public function deleteBiller(Biller $biller): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $biller->delete();
        return redirect()->route('master-data.billers')->with('success', 'Biller deleted successfully.');
    }

    /**
     * Display transaction types.
     */
    public function transactionTypes(): View
    {
        $transactionTypes = TransactionType::latest()->paginate(20);
        return view('master-data.transaction-types.index', compact('transactionTypes'));
    }

    /**
     * Store transaction type.
     */
    public function storeTransactionType(Request $request): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:transaction_types,name',
            'code' => 'nullable|string|max:50|unique:transaction_types,code',
        ]);

        TransactionType::create(array_merge($validated, ['is_active' => true]));

        return redirect()->route('master-data.transaction-types')->with('success', 'Transaction type created successfully.');
    }

    /**
     * Update transaction type.
     */
    public function updateTransactionType(Request $request, TransactionType $transactionType): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:transaction_types,name,' . $transactionType->id,
            'code' => 'nullable|string|max:50|unique:transaction_types,code,' . $transactionType->id,
            'is_active' => 'boolean',
        ]);

        $transactionType->update($validated);

        return redirect()->route('master-data.transaction-types')->with('success', 'Transaction type updated successfully.');
    }

    /**
     * Delete transaction type.
     */
    public function deleteTransactionType(TransactionType $transactionType): RedirectResponse
    {
        // Double-check admin authorization
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }

        $transactionType->delete();
        return redirect()->route('master-data.transaction-types')->with('success', 'Transaction type deleted successfully.');
    }
}
