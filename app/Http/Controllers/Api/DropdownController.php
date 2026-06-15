<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Biller;
use App\Models\TransactionType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DropdownController extends Controller
{
    /**
     * Get products from database
     */
    public function products(Request $request): JsonResponse
    {
        $query = Product::where('is_active', true);
        
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderBy('name')->get();

        return response()->json($products);
    }

    /**
     * Get categories from database
     */
    public function categories(Request $request): JsonResponse
    {
        $query = Category::where('is_active', true);
        
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->orderBy('name')->get();

        return response()->json($categories);
    }

    /**
     * Get billers from database
     */
    public function billers(Request $request): JsonResponse
    {
        $query = Biller::where('is_active', true);
        
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $billers = $query->orderBy('name')->get();

        return response()->json($billers);
    }

    /**
     * Get transaction types from database
     */
    public function transactionTypes(Request $request): JsonResponse
    {
        $query = TransactionType::where('is_active', true);
        
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $transactionTypes = $query->orderBy('name')->get();

        return response()->json($transactionTypes);
    }
}
