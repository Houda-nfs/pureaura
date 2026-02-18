<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @property \Illuminate\Database\Eloquent\Collection|Product[] $favorites
 * @method \Illuminate\Database\Eloquent\Relations\BelongsToMany favorites()
 */
class FavoriteController extends Controller
{
    /**
     * Afficher la page des favoris
     */
    public function index()
    {
        // Récupérer les favoris de l'utilisateur connecté avec leurs produits
        $favorites = Favorite::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->filter(fn($fav) => $fav->product); // Filtrer ceux dont le produit existe

        return view('favorites.index', compact('favorites'));
    }

    /**
     * Ajouter un produit aux favoris
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;

        // Vérifier si déjà dans les favoris
        $exists = Favorite::where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->exists();

        if (!$exists) {
            Favorite::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Produit ajouté aux favoris'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produit déjà dans les favoris'
        ]);
    }

    /**
     * Retirer un produit des favoris
     */
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;

        $deleted = Favorite::where('user_id', $userId)
                ->where('product_id', $productId)
                ->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Produit retiré des favoris'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produit non trouvé dans les favoris'
        ], 404);
    }

    /**
     * Ajouter ou retirer un favori (toggle)
     */
    public function toggle($id)
{
    $user = Auth::user();

    // Vérifie si le produit existe
    if (!Product::find($id)) {
        return response()->json([
            'success' => false,
            'message' => 'Produit non trouvé'
        ], 404);
    }

    if ($user->favorites()->where('product_id', $id)->exists()) {
        $user->favorites()->detach($id);
        return response()->json([
            'success' => true,
            'action' => 'removed',
            'message' => 'Produit retiré des favoris'
        ]);
    } else {
        $user->favorites()->attach($id);
        return response()->json([
            'success' => true,
            'action' => 'added',
            'message' => 'Produit ajouté aux favoris'
        ]);
    }
}


    /**
     * Compter le nombre de favoris de l'utilisateur
     */
    public function count()
    {
        $count = Favorite::where('user_id', Auth::id())->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }
}
