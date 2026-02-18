<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Cart; // si ce n'est pas déjà là
use App\Models\Product; // si tu en as besoin
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Afficher la page du panier
     */
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();

        $favoriteIds = Favorite::where('user_id', auth()->id())
                                ->pluck('product_id')
                                ->toArray();

        $cartTotal = $cartItems->sum(function($item){
            return ($item->product->price - $item->product->discount) * $item->quantity;
        });

        return view('cart.index', compact('cartItems','favoriteIds','cartTotal'));
    }



    /**
     * Ajouter un produit au panier
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $productId = $request->product_id;
        $userId = Auth::id();
        $quantity = $request->quantity ?? 1;

        $cart = Cart::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();

        if ($cart) {
            $cart->quantity += $quantity;
            $cart->save();

            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté dans le panier',
                'action' => 'updated'
            ]);
        } else {
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté au panier',
                'action' => 'added'
            ]);
        }
    }


    /**
     * Mettre à jour la quantité d'un produit dans le panier
     */
    public function updateQuantity(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;
        $quantity = $request->quantity;

        $cart = Cart::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->first();

        if ($cart) {
            $cart->quantity = $quantity;
            $cart->save();

            return response()->json([
                'success' => true,
                'message' => 'Produit mis à jour dans le panier'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produit non trouvé dans le panier'
        ], 404);
    }
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;

        $cartItem = Cart::where('user_id', $userId)
                        ->where('product_id', $productId)
                        ->first();

        if ($cartItem) {
            // Remove from cart
            $cartItem->delete();

            return response()->json([
                'success' => true,
                'message' => 'Produit retiré du panier',
                'action' => 'removed'
            ]);
        } else {
            // Add to cart
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => 1
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté au panier',
                'action' => 'added'
            ]);
        }
    }

    /**
     * Retirer un produit du panier
     */
public function remove(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id'
    ]);

    $cartItem = Cart::where('user_id', Auth::id())
                    ->where('product_id', $request->product_id)
                    ->first();

    if(!$cartItem){
        return response()->json([
            'success' => false,
            'message' => 'Produit introuvable dans le panier'
        ], 404);
    }

    $cartItem->delete();

    return response()->json([
        'success' => true,
        'message' => 'Produit supprimé du panier'
    ]);
}

    /**
     * Vider le panier
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => 'Panier vidé'
        ]);
    }

    /**
     * Obtenir le nombre d'articles dans le panier
     */
    public function count()
    {
        $count = Cart::where('user_id', Auth::id())->count();
        
        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Obtenir le total du panier
     */
    public function total()
    {
        $cartItems = Cart::with('product')
                        ->where('user_id', Auth::id())
                        ->get();

        $total = $cartItems->sum(function ($item) {
            $price = $item->product->price - $item->product->discount;
            return $price * $item->quantity;
        });

        return response()->json([
            'success' => true,
            'total' => $total
        ]);
    }
}