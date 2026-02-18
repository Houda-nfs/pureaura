@extends('layouts.fronts')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
    /* ===========================
   CONTAINER & GRID
=========================== */
.products-container { max-width: 1400px; margin:auto; padding:30px; }
.products-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; transition:all 0.3s ease; }
@media(max-width:1200px){ .products-grid{ grid-template-columns:repeat(3,1fr); } }
@media(max-width:900px){ .products-grid{ grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px){ .products-grid{ grid-template-columns:1fr; } }

/* ===========================
   PRODUCT CARD - MODERN PROFESSIONAL
=========================== */
.product-card { 
    background:#fff; 
    overflow:hidden; 
    position:relative; 
    display:flex; 
    flex-direction:column; 
    transition: transform 0.35s ease, box-shadow 0.35s ease, opacity 0.3s ease;
    padding:15px; /* generous padding */
    border:none; /* remove border radius */
    box-shadow:0 2px 10px rgba(0,0,0,0.08); /* subtle shadow */
}
.product-card:hover { 
    transform:translateY(-4px); 
    box-shadow:0 8px 25px rgba(0,0,0,0.15); 
}
.product-card.hidden { display:none; opacity:0; }

.badge { 
    position:absolute; top:12px; right:12px; padding:5px 10px; font-size:11px; font-weight:600; color:#fff; 
    box-shadow:0 2px 6px rgba(0,0,0,.12); 
    transform:rotate(-3deg); 
    z-index:10; 
}
.badge-new { background:#111; }
.badge-discount { background:#e74c3c; font-size:10px; padding:4px 8px; margin-left:6px; position:static; }

.product-image { 
    width:100%; 
    aspect-ratio:4/5; 
    overflow:hidden; 
    position:relative; 
    background:#f6f6f6; 
    border-bottom:1px solid #eee; 
}
.slider { display:flex; transition:transform 0.5s ease; height:100%; }
.slider img { width:100%; height:100%; object-fit:cover; flex-shrink:0; transition:transform 0.5s ease, filter 0.5s ease; }
.product-card:hover .slider img { transform:scale(1.03); filter:brightness(1.03); }

.product-actions { position:absolute; top:12px; right:12px; display:flex; flex-direction:column; gap:6px; opacity:0; transition:opacity 0.3s; }
.product-card:hover .product-actions { opacity:1; }

.action-btn { width:32px; height:32px; border-radius:50%; background:#fff; border:none; font-size:14px; cursor:pointer; box-shadow:0 2px 6px rgba(0,0,0,0.12); transition:0.3s; }
.action-btn:hover { background:#111; color:#fff; }
.action-btn.wishlist.active { background:#ff4d6d; color:#fff; }
.action-btn.cart.active { background:#27ae60; color:#fff; }

.product-body { padding:12px 8px; text-align:center; flex:1; display:flex; flex-direction:column; justify-content:space-between; }
.product-title { font-family:'Playfair Display', serif; font-size:15px; font-weight:600; margin-bottom:4px; color:#111; }
.product-meta { font-size:12px; color:#555; margin-bottom:6px; }
.price { font-size:14px; font-weight:600; color:#111; }
.old-price { font-size:11px; color:#999; text-decoration:line-through; margin-left:4px; }
.btn-view { margin-top:8px; padding:6px 14px; background:#111; color:#fff; text-decoration:none; font-size:12px; transition:0.3s; display:inline-block; }
.btn-view:hover { background:#333; }

/* PAGINATION */
.pagination { display:flex; justify-content:center; margin-top:25px; gap:6px; font-size:13px; }
.pagination a, .pagination span { display:inline-block; padding:5px 10px; border-radius:0; border:1px solid #ddd; color:#111; text-decoration:none; min-width:30px; text-align:center; }
.pagination a:hover { background:#111; color:#fff; border-color:#111; }
.pagination .active span { background:#111; color:#fff; border-color:#111; }

/* FILTER BAR */
.filter-bar {
    max-width:1400px; margin:auto; padding:18px 25px; background:#f8f8f8; 
    display:flex; flex-wrap:wrap; gap:12px; margin-bottom:30px; align-items:center;
}
.filter-bar select, .filter-bar input { padding:8px 14px; border:1px solid #ccc; font-size:13px; outline:none; transition:0.3s; border-radius:0; }
.filter-bar select:focus, .filter-bar input:focus { border-color:#111; box-shadow:0 0 5px rgba(0,0,0,0.1); }
.filter-bar button { padding:9px 18px; border:none; background:#111; color:#fff; font-size:13px; cursor:pointer; transition:0.3s; border-radius:0; }
.filter-bar button:hover { background:#555; }

/* MINI CART BUTTON */
.mini-cart-btn {
    position: fixed; top:20px; right:20px; background:#111; color:#fff; border:none; width:50px; height:50px; font-size:20px; cursor:pointer; display:flex; align-items:center; justify-content:center; z-index:1000; border-radius:0; transition:0.3s;
}
.mini-cart-btn:hover { background:#555; }

/* CART COUNT BADGE */
.mini-cart-count {
    position:absolute; top:-6px; right:-6px; background:red; color:#fff; font-size:12px; font-weight:bold; width:18px; height:18px; border-radius:50%; display:flex; align-items:center; justify-content:center;
}

/* MINI CART POPUP */
.mini-cart-popup {
    position:fixed; top:80px; right:20px; width:320px; background:#fff; padding:18px; display:none; flex-direction:column; z-index:1001; box-shadow:0 6px 25px rgba(0,0,0,0.25); border-radius:0;
}
.mini-cart-popup h4 { margin-bottom:12px; font-size:15px; font-weight:600; }
.mini-cart-popup .items { max-height:220px; overflow-y:auto; margin-bottom:12px; }
.mini-cart-popup .item { display:flex; justify-content:space-between; margin-bottom:8px; font-size:13px; }
.mini-cart-popup .subtotal { font-weight:600; border-top:1px solid #ddd; padding-top:8px; margin-top:8px; text-align:right; }
.mini-cart-popup button { margin-top:10px; padding:10px 0; border:none; font-weight:600; cursor:pointer; border-radius:0; }
.btn-view-cart { background:#111; color:#fff; margin-bottom:6px; transition:0.3s; }
.btn-view-cart:hover { background:#333; }
.btn-checkout { background:#27ae60; color:#fff; transition:0.3s; }
.btn-checkout:hover { background:#2ecc71; }

</style>

<!-- MINI CART BUTTON -->
<button class="mini-cart-btn" id="mini-cart-btn">
    <i class="fa fa-shopping-cart"></i>
    <span id="mini-cart-count" class="mini-cart-count">{{ $cartItems->count() ?? 0 }}</span>
</button>

<div class="mini-cart-popup" id="mini-cart-popup">
    <h4>Mon Panier</h4>
    <div class="items" id="mini-cart-items">
        @foreach($cartItems as $item)
            @php $price = $item->product->price - $item->product->discount; @endphp
            <div class="item">
                <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                <span>{{ number_format($price * $item->quantity, 2) }} DH</span>
            </div>
        @endforeach
    </div>
    <div class="subtotal">Sous-total: {{ number_format($cartTotal,2) }} DH</div>
    <button class="btn-view-cart" onclick="window.location='{{ route('cart.index') }}'">Voir mon panier</button>
    <button class="btn-checkout" onclick="window.location='{{ route('checkout') }}'">Commander</button>
</div>

<!-- FILTER BAR -->
<div class="filter-bar">
    {{-- Catégories --}}
    <select id="filter-category">
        <option value="">Toutes les catégories</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>

    {{-- Sous-catégories dynamiques --}}
    <!-- <select id="filter-subcategory">
        <option value="">Toutes les sous-catégories</option>
        @if(isset($subcategories))
            @foreach($subcategories as $subcategory)
                <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
            @endforeach
        @endif
    </select> -->



    {{-- Marques --}}
    <select id="filter-brand">
        <option value="">Toutes les marques</option>
        @foreach($brands as $brand)
            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
        @endforeach
    </select>

    <input type="number" id="filter-min-price" placeholder="Prix min" min="0">
    <input type="number" id="filter-max-price" placeholder="Prix max" min="0">

    <button id="filter-apply">Filtrer</button>
    <button id="filter-reset" style="background:#777;">Réinitialiser</button>
</div>


<!-- PRODUCTS GRID -->
<div class="products-grid">
    @foreach($products as $product)
    <div class="product-card" data-slider
         data-category="{{ $product->category_id ?? 0 }}"
         data-brand="{{ $product->brand_id ?? 0 }}"
         data-price="{{ $product->price - $product->discount }}">
        @if(\Carbon\Carbon::parse($product->created_at)->gt(now()->subDays(4)))
            <div class="badge badge-new">Nouveau</div>
        @endif

        <div class="product-image">
            <div class="slider">
                @if($product->image1)<img src="{{ asset($product->image1) }}">@endif
                @if($product->image2)<img src="{{ asset($product->image2) }}">@endif
                @if($product->image3)<img src="{{ asset($product->image3) }}">@endif
            </div>

            @auth
            <div class="product-actions">
                <button class="action-btn wishlist {{ in_array($product->id,$favoriteIds??[]) ? 'active':'' }}" data-id="{{ $product->id }}">
                    {{ in_array($product->id,$favoriteIds??[]) ? '♥' : '♡' }}
                </button>

                <button class="action-btn cart {{ in_array($product->id, $cartIds??[]) ? 'active':'' }}" data-id="{{ $product->id }}">
                    {{ in_array($product->id, $cartIds??[]) ? '✔' : '🛒' }}
                </button>
            </div>
            @endauth
        </div>

        <div class="product-body">
            <div>
                <div class="product-title">{{ $product->name }}</div>
                <div class="product-meta">{{ $product->brand->name ?? '' }} · {{ $product->category->name ?? '' }}</div>
                @if($product->discount>0)
                    <span class="badge badge-discount">-{{ round(($product->discount/$product->price)*100) }}%</span>
                    <div>
                        <span class="price">{{ number_format($product->price-$product->discount,2) }} DH</span>
                        <span class="old-price">{{ number_format($product->price,2) }} DH</span>
                    </div>
                @else
                    <div class="price">{{ number_format($product->price,2) }} DH</div>
                @endif
            </div>
           <a href="{{ route('products.show',[$product->id,$product->slug]) }}" class="btn-view">VOIR</a>
        </div>
    </div>
    @endforeach
</div>

<div class="pagination">{{ $products->links() }}</div>
<script>
const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const isAuth = @json(auth()->check());

/* =========================
   MINI CART TOGGLE
=========================== */
const miniCartBtn = document.getElementById('mini-cart-btn');
const miniCartPopup = document.getElementById('mini-cart-popup');

miniCartBtn.addEventListener('click', () => {
    miniCartPopup.style.display = miniCartPopup.style.display === 'flex' ? 'none' : 'flex';
});

document.addEventListener('click', (e) => {
    if (!miniCartPopup.contains(e.target) && !miniCartBtn.contains(e.target)) {
        miniCartPopup.style.display = 'none';
    }
});

/* =========================
   UPDATE MINI CART COUNT
=========================== */
function updateMiniCart(){
    fetch("{{ route('cart.total') }}")
        .then(res => res.json())
        .then(data => {
            document.getElementById('mini-cart-count').textContent = data.count ?? 0;
        });
}
updateMiniCart();

/* =========================
   CART & WISHLIST HANDLER
=========================== */
document.addEventListener('click', function(e){

    /* FAVORITES */
    if(e.target.classList.contains('wishlist')){
        let btn = e.target;
        let productId = btn.dataset.id;

        if(!isAuth){
            alert("Veuillez vous connecter pour ajouter aux favoris");
            return;
        }

        fetch("{{ url('favorites/toggle') }}/" + productId, {
            method:"POST",
            headers:{
                "Content-Type":"application/json",
                "X-CSRF-TOKEN": csrf
            },
            body: JSON.stringify({product_id: productId})
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.action === "added"){
                btn.classList.add("active");
                btn.innerHTML="♥";
            }else{
                btn.classList.remove("active");
                btn.innerHTML="♡";
            }
        });
    }

    /* CART */
    if(e.target.classList.contains('cart')){
        let btn = e.target;
        let productId = btn.dataset.id;

        if(!isAuth){
            alert("Veuillez vous connecter pour ajouter au panier");
            return;
        }

        fetch("{{ route('cart.add') }}",{
            method:"POST",
            headers:{
                "Content-Type":"application/json",
                "X-CSRF-TOKEN": csrf
            },
            body: JSON.stringify({product_id: productId})
        })
        .then(res => res.json())
        .then(data => {
            if(data.action === "added"){
                btn.classList.add("active");
                btn.innerHTML="✔";
            }else{
                btn.classList.remove("active");
                btn.innerHTML="🛒";
            }
            updateMiniCart();
            alert(data.message);
        })
        .catch(()=>{ alert("Erreur serveur"); });
    }
});

/* =========================
   FILTER
=========================== */
function applyFilter(){
    const category = document.getElementById('filter-category').value;
    const brand = document.getElementById('filter-brand').value;
    const subcategory = document.getElementById('filter-subcategory').value;
    const minPrice = parseFloat(document.getElementById('filter-min-price').value) || 0;
    const maxPrice = parseFloat(document.getElementById('filter-max-price').value) || Infinity;

    document.querySelectorAll('.product-card').forEach(card => {
        const cardCategory = card.dataset.category;
        const cardBrand = card.dataset.brand;
        const cardSubcategory = card.dataset.subcategory ?? ""; // add subcategory to product-card in Blade
        const cardPrice = parseFloat(card.dataset.price);

        const matchCategory = !category || category === cardCategory;
        const matchBrand = !brand || brand === cardBrand;
        const matchSubcategory = !subcategory || subcategory === cardSubcategory;
        const matchPrice = cardPrice >= minPrice && cardPrice <= maxPrice;

        card.style.display = (matchCategory && matchSubcategory && matchBrand && matchPrice) ? 'flex' : 'none';
    });
}

document.getElementById('filter-apply').addEventListener('click', applyFilter);
document.getElementById('filter-reset').addEventListener('click', () => {
    document.getElementById('filter-category').value = "";
    document.getElementById('filter-subcategory').value = "";
    document.getElementById('filter-brand').value = "";
    document.getElementById('filter-min-price').value = "";
    document.getElementById('filter-max-price').value = "";
    applyFilter();
});

// =========================
// SUBCATEGORY DYNAMIC LOAD
// =========================
const categorySelect = document.getElementById('filter-category');
const subcategorySelect = document.getElementById('filter-subcategory');

categorySelect.addEventListener('change', function() {
    const categoryId = this.value;

    // Reset subcategories
    subcategorySelect.innerHTML = '<option value="">Toutes les sous-catégories</option>';

    if (!categoryId) {
        subcategorySelect.disabled = true;
        return;
    }

    subcategorySelect.disabled = false;

    fetch(`/categories/${categoryId}/subcategories`)
        .then(res => res.json())
        .then(data => {
            data.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.textContent = sub.name;
                subcategorySelect.appendChild(option);
            });
        })
        .catch(err => console.error(err));
});

/* =========================
   IMAGE SLIDER
=========================== */
document.querySelectorAll('[data-slider]').forEach(card => {
    const slider = card.querySelector('.slider');
    let index = 0;
    let timer;

    card.addEventListener('mouseenter', () => {
        if(slider.children.length <= 1) return;

        timer = setInterval(() => {
            index = (index + 1) % slider.children.length;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }, 1200);
    });

    card.addEventListener('mouseleave', () => {
        clearInterval(timer);
        index = 0;
        slider.style.transform = 'translateX(0)';
    });
});
</script>

@endsection
