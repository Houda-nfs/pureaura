<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Favorite;
use App\Models\Cart;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Homepage / products listing
     */
    public function index()
    {
        // HERO PRODUCTS
        $heroProducts = Product::where('is_featured', 1)
            ->where('stock', '>', 0)
            ->with(['brand','category'])
            ->latest()
            ->take(3)
            ->get();

        // NORMAL PRODUCTS
        $products = Product::where('stock', '>', 0)
            ->with(['brand','category'])
            ->latest()
            ->take(8)
            ->get();

        // CATEGORIES
        $categories = Category::orderBy('name')->get()->map(function ($category) {
            $category->image = $category->image ?? 'uploads/category-placeholder.jpg';
            return $category;
        });

        // SUBCATEGORIES
        $subcategories = Subcategory::orderBy('name')->get(); 

        // BRANDS
        $brands = Brand::orderBy('name')->get()->map(function ($brand) {
            $brand->image = $brand->image ?? 'uploads/brand-placeholder.jpg';
            return $brand;
        });

        return view('products.index', compact(
            'heroProducts',
            'products',
            'categories',
            'subcategories', 
            'brands'
        ));
    }



    /**
     * Display page with filters + cart + favorites
     */
    public function display(Request $request, $categorySlug = null)
    {
        $query = Product::query();

        $category = null; // pour la catégorie active dans la barre

        // Si un slug est passé, on filtre par catégorie
        if ($categorySlug) {
            $category = Category::where('slug', $categorySlug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // FILTRES via request
        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        if ($request->filled('category')) {
            // Ici request->category contient l'id, on peut filtrer
            $query->where('category_id', $request->category);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // PRODUITS avec relations
        $products = $query->with(['brand','category'])->paginate(8);

        // DONNÉES POUR LES FILTRES
        $brands = Brand::all();
        $categories = Category::all();

        // DONNÉES UTILISATEUR
        $favoriteIds = [];
        $cartIds = [];
        $cartItems = collect();
        $cartTotal = 0;

        if (Auth::check()) {
            $userId = Auth::id();

            $favoriteIds = Favorite::where('user_id', $userId)
                ->pluck('product_id')
                ->toArray();

            $cartItems = Cart::with('product')
                ->where('user_id', $userId)
                ->get();

            $cartIds = $cartItems->pluck('product_id')->toArray();

            $cartTotal = $cartItems->sum(function($item){
                return ($item->product->price - $item->product->discount) * $item->quantity;
            });
        }

        return view('products.display', compact(
            'products',
            'brands',
            'categories',
            'favoriteIds',
            'cartIds',
            'cartItems',
            'cartTotal',
            'category' // catégorie active si slug passé
        ));
    }



    /**
     * Single product page
     */
    public function show($id, $slug)
    {
        $product = Product::findOrFail($id);

        // Redirect if slug incorrect
        if ($product->slug !== $slug) {
            return redirect()->route('products.show', [
                'id' => $product->id,
                'slug' => $product->slug
            ]);
        }

        // Similar products
        $similarProducts = Product::where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('brand_id', $product->brand_id)
                  ->orWhere('category_id', $product->category_id);
            })
            ->take(4)
            ->get();

        // Favorites for logged user
        $favoriteIds = [];

        if (Auth::check()) {
            $favoriteIds = Favorite::where('user_id', Auth::id())
                ->pluck('product_id')
                ->toArray();
        }

        return view('products.show', compact(
            'product',
            'similarProducts',
            'favoriteIds'
        ));
    }


    /**
     * AJAX filter
     */
    public function filter(Request $request)
    {
        $query = Product::query();

        if ($request->brand) {
            $query->where('brand_id', $request->brand);
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->with(['brand','category'])->paginate(12);

        return view('products.partials.products_grid', compact('products'));
    }


    /**
     * Similar products page
     */
    public function similar(Request $request)
    {
        $products = Product::where('brand_id', $request->brand)
            ->orWhere('category_id', $request->category)
            ->paginate(12);

        return view('products.similar', compact('products'));
    }

    public function getSubcategories($categoryId)
    {
        // Get subcategories for the given category
        $subcategories = Subcategory::where('category_id', $categoryId)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        // Return JSON for AJAX
        return response()->json($subcategories);
    }

    public function categoryDisplay($slug)
    {
        // Récupérer la catégorie
        $category = Category::where('slug', $slug)->firstOrFail();

        // Récupérer les produits de cette catégorie
        $products = Product::where('category_id', $category->id)
                            ->paginate(12); // pagination

        // Tous les filtres (categories, brands) pour le select
        $categories = Category::all();
        $brands = Brand::all();

        // Sous-catégories si nécessaire
        $subcategories = $category->subcategories ?? [];

        // Panier pour mini-cart
        $cartItems = Cart::with('product')->where('user_id', auth()->id() ?? 0)->get();
        $cartTotal = $cartItems->sum(fn($item) => ($item->product->price - $item->product->discount) * $item->quantity);

        return view('products.display', compact(
            'products', 'categories', 'brands', 'subcategories', 'category', 'cartItems', 'cartTotal'
        ));
    }


}
