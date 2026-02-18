@foreach($products as $product)
<div class="product-card" data-slider
     data-category="{{ $product->category_id ?? 0 }}"
     data-subcategory="{{ $product->subcategory_id ?? 0 }}"
     data-brand="{{ $product->brand_id ?? 0 }}"
     data-price="{{ $product->price - $product->discount }}">

    {{-- BADGE NEW --}}
    @if(\Carbon\Carbon::parse($product->created_at)->gt(now()->subDays(4)))
        <div class="badge badge-new">Nouveau</div>
    @endif

    {{-- IMAGE SLIDER --}}
    <div class="product-image">
        <div class="slider">
            @if($product->image1)
                <img src="{{ asset($product->image1) }}" alt="{{ $product->name }}">
            @endif
            @if($product->image2)
                <img src="{{ asset($product->image2) }}" alt="{{ $product->name }}">
            @endif
            @if($product->image3)
                <img src="{{ asset($product->image3) }}" alt="{{ $product->name }}">
            @endif
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="product-actions">

            @auth
            {{-- FAVORIS --}}
            <button class="action-btn wishlist {{ in_array($product->id,$favoriteIds ?? []) ? 'active':'' }}" 
                    data-id="{{ $product->id }}">
                {{ in_array($product->id,$favoriteIds ?? []) ? '♥' : '♡' }}
            </button>


            {{-- PANIER --}}
            <button class="action-btn cart {{ in_array($product->id,$cartIds ?? []) ? 'active':'' }}" 
                   data-id="{{ $product->id }}">
                {{ in_array($product->id,$cartIds ?? []) ? '✔' : '🛒' }}
            </button>

            @endauth

            @guest
            {{-- SI PAS CONNECTÉ --}}
            <button class="action-btn wishlist" onclick="alert('Veuillez vous connecter')">♡</button>
            <button class="action-btn cart" onclick="alert('Veuillez vous connecter')">🛒</button>
            @endguest

        </div>
    </div>

    {{-- BODY --}}
    <div class="product-body">
        <div>
            <div class="product-title">{{ $product->name }}</div>

            <div class="product-meta">
                {{ $product->brand->name ?? 'Sans marque' }} · 
                {{ $product->category->name ?? 'Sans catégorie' }}
            </div>

            {{-- PRICE --}}
            @if($product->discount > 0)
                <div class="price-wrapper">
                    <span class="badge badge-discount price-badge">
                        -{{ round(($product->discount / $product->price) * 100) }}%
                    </span>
                </div>

                <div>
                    <span class="price">
                        {{ number_format($product->price - $product->discount, 2) }} DH
                    </span>
                    <span class="old-price">
                        {{ number_format($product->price, 2) }} DH
                    </span>
                </div>
            @else
                <div class="price">
                    {{ number_format($product->price, 2) }} DH
                </div>
            @endif
        </div>

        {{-- VIEW --}}
        <a href="{{ route('products.show', ['id'=>$product->id,'slug'=>$product->slug]) }}" 
           class="btn-view">
            Voir
        </a>
    </div>

</div>
@endforeach
