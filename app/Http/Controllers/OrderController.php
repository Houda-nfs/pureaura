<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Affiche la page de checkout avec les produits du panier
    public function checkout()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('products.display')
                ->with('error', 'Votre panier est vide');
        }

        return view('checkout.index', compact('cartItems'));
    }

    // Enregistre une commande depuis le checkout
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'payment_method' => 'required',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        // Vérification du stock
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return back()->with('error', 'Stock insuffisant pour ' . $item->product->name);
            }
        }

        // Calcul total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += ($item->product->price - $item->product->discount) * $item->quantity;
        }

        $shipping = 25;
        $total += $shipping;

        // Création de la commande
        $order = Order::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'payment_method' => $request->payment_method,
            'total' => $total,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        // Enregistrement des produits dans OrderItem
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product->id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);

            // Diminuer le stock
            $item->product->decrement('stock', $item->quantity);
        }

        // Créer l'historique de la commande
        OrderHistory::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'total' => $order->total,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'name' => $order->name,
            'phone' => $order->phone,
            'address' => $order->address,
            'city' => $order->city,
        ]);

        // Vider le panier
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('checkout.success')->with('success', 'Commande passée avec succès !');
    }

    // Page de succès après une commande
    public function success()
    {
        return view('checkout.success');
    }

    // Vérification du stock d’un produit (API)
    public function checkStock(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $product = Product::find($request->product_id);

        return response()->json([
            'success' => true,
            'stock' => $product->stock,
            'price' => $product->price - $product->discount
        ]);
    }

    // Afficher l'historique des commandes pour l'utilisateur connecté
    public function history()
    {
        $orderHistories = OrderHistory::where('user_id', Auth::id())
            ->latest()
            ->get([
                'id',
                'order_id',
                'user_id',
                'total',
                'status',
                'payment_status',
                'name',
                'phone',
                'address',
                'city',
                'created_at',
                'updated_at'
            ]);

        return view('orders.history', compact('orderHistories'));
    }
}
