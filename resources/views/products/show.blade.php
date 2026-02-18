@extends('layouts.fronts')

@section('content')

<style>
:root{
    --dark:#111;
    --gray:#777;
    --light:#f6f6f6;
    --white:#fff;
    --gold:#c9a44c;
    --success:#27ae60;
    --danger:#e74c3c;
    --hover-dark:#333;
}

body{
    background:var(--light);
    font-family:'Jost',sans-serif;
    color:var(--dark);
}

/* PAGE */
.product-page{
    max-width:1200px;
    margin:auto;
    padding:60px 20px;
}

/* GRID */
.product-grid{
    display:grid;
    grid-template-columns:400px 1fr;
    gap:50px;
    margin-bottom:80px;
}

/* GALLERY */
.product-gallery{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.gallery-main{
    display:flex;
    justify-content:center;
    align-items:center;
    background:var(--white);
    border-radius:12px;
    overflow:hidden;
    max-height:360px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    transition:.4s;
}

.gallery-main img{
    max-width:100%;
    max-height:100%;
    object-fit:contain;
    transition:.4s;
}

.gallery-main:hover{
    transform:scale(1.03);
}

.gallery-thumbs{
    display:flex;
    justify-content:center;
    gap:10px;
}

.gallery-thumbs img{
    width:60px;
    height:60px;
    object-fit:cover;
    cursor:pointer;
    opacity:.6;
    border-radius:8px;
    border:2px solid transparent;
    transition:.3s;
}

.gallery-thumbs img.active,
.gallery-thumbs img:hover{
    opacity:1;
    border-color:var(--gold);
    box-shadow:0 2px 12px rgba(0,0,0,.25);
}

/* PRODUCT INFO */
.product-info h1{
    font-size:34px;
    font-weight:700;
    margin-bottom:10px;
    text-transform:capitalize;
}

.product-meta{
    font-size:14px;
    color:var(--gray);
    margin-bottom:16px;
}

.price-wrapper{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:16px;
}

.price{
    font-size:28px;
    font-weight:700;
    color:var(--dark);
}

.old-price{
    font-size:13px;
    color:#aaa;
    text-decoration:line-through;
}

.badge{
    font-size:12px;
    padding:4px 12px;
    border-radius:8px;
    background:var(--gold);
    color:#fff;
    text-transform:uppercase;
}

.stock{
    font-size:14px;
    margin-bottom:24px;
    font-weight:500;
}

/* ACTIONS */
.actions{
    display:flex;
    gap:15px;
    margin-bottom:30px;
    align-items:center;
}

.actions input[type=number]{
    width:70px;
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
    text-align:center;
    font-size:14px;
}

.actions button{
    padding:12px 30px;
    border-radius:10px;
    font-size:14px;
    text-transform:uppercase;
    border:none;
    background:var(--dark);
    color:#fff;
    cursor:pointer;
    transition:.3s;
}

.actions button:hover{
    background:var(--hover-dark);
    transform:translateY(-2px);
}

.actions button.outline{
    background:transparent;
    color:var(--dark);
    border:1px solid var(--dark);
}

.actions button.outline:hover{
    background:var(--gold);
    color:#fff;
    border:none;
}

/* DESCRIPTION */
.section{
    margin-top:25px;
}

.section h4{
    font-size:14px;
    text-transform:uppercase;
    margin-bottom:10px;
    font-weight:700;
}

.section p{
    font-size:15px;
    line-height:1.8;
    color:#444;
}

/* SIMILAR PRODUCTS */
.similar-section{
    margin-top:60px;
}

.similar-section h3{
    font-size:20px;
    margin-bottom:20px;
    text-transform:uppercase;
}

.similar-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:20px;
}

.similar-card{
    background:var(--white);
    border-radius:15px;
    overflow:hidden;
    transition:.35s;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.similar-card:hover{
    transform:translateY(-5px) scale(1.03);
    box-shadow:0 18px 40px rgba(0,0,0,.25);
}

.similar-card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.similar-content{
    padding:12px;
    text-align:center;
}

.similar-content h5{
    font-size:15px;
    font-weight:600;
    margin-bottom:8px;
}

.similar-price{
    font-size:14px;
    font-weight:700;
    margin-bottom:12px;
    color:var(--dark);
}

.similar-content a{
    display:inline-block;
    padding:8px 18px;
    border-radius:10px;
    font-size:13px;
    background:var(--gold);
    text-transform:uppercase;
    border:none;
    color:#fff;
    text-decoration:none;
    transition:.3s;
}

.similar-content a:hover{
    background:var(--dark);
}

/* TOAST NOTIFICATIONS */
.toast-notification{
    position:fixed;
    top:20px;
    right:20px;
    background:var(--dark);
    color:white;
    padding:12px 20px;
    border-radius:6px;
    z-index:1000;
    opacity:0;
    transform:translateX(100%) scale(0.8);
    transition:.5s;
    pointer-events:none;
}

.toast-notification.show{
    opacity:1;
    transform:translateX(0) scale(1);
}

/* RESPONSIVE */
@media(max-width:900px){
    .product-grid{
        grid-template-columns:1fr;
    }

    .gallery-main{
        max-height:250px;
    }

    .similar-card img{
        height:180px;
    }
}
</style>

<div class="product-page">

    {{-- PRODUCT --}}
    <div class="product-grid">

        {{-- GALLERY --}}
        <div class="product-gallery">
            <div class="gallery-main">
                <img id="mainImage"
                     src="{{ asset($product->image1 ?? 'images/no-image.png') }}">
            </div>

            <div class="gallery-thumbs">
                @foreach(['image1','image2','image3'] as $img)
                    @if($product->$img)
                        <img src="{{ asset($product->$img) }}"
                             data-src="{{ asset($product->$img) }}"
                             class="thumb">
                    @endif
                @endforeach
            </div>
        </div>

        {{-- INFO --}}
        <div class="product-info">

            <h1>{{ $product->name }}</h1>

            <div class="product-meta">
                {{ $product->brand->name ?? 'Sans marque' }} ·
                {{ $product->category->name ?? 'Sans catégorie' }}
            </div>

            <div class="price-wrapper">
                <span class="price">
                    {{ number_format($product->price - $product->discount,2) }} DH
                </span>

                @if($product->discount)
                    <span class="old-price">{{ number_format($product->price,2) }} DH</span>
                    <span class="badge">
                        -{{ round(($product->discount/$product->price)*100) }}%
                    </span>
                @endif
            </div>

            <div class="stock {{ $product->stock > 0 ? 'in-stock' : 'out-stock' }}">
                {{ $product->stock > 0 ? 'En stock' : 'Rupture de stock' }}
            </div>

            {{-- ACTIONS --}}
            <div class="actions">

                {{-- Quantité --}}
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}">

                {{-- Ajouter au panier --}}
                <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit">Ajouter au panier</button>
                </form>

                {{-- Favoris --}}
                <form action="{{ route('favorites.toggle', $product->id) }}" method="POST" class="toggle-fav">
                    @csrf
                    <button type="submit" class="outline heart-btn">
                        @if(Auth::check() && Auth::user()->favorites->contains('id', $product->id))
                            ♥
                        @else
                            ♡
                        @endif
                    </button>
                </form>



            </div>

            @if($product->description)
                <div class="section">
                    <h4>Description</h4>
                    <p>{!! nl2br(e($product->description)) !!}</p>
                </div>
            @endif

        </div>
    </div>

    {{-- SIMILAR PRODUCTS --}}
    @if($similarProducts->count())
    <div class="similar-section">
        <h3>Produits similaires</h3>

        <div class="similar-grid">
            @foreach($similarProducts as $item)
                <div class="similar-card">

                    <img src="{{ asset($item->image1 ?? 'images/no-image.png') }}">

                    <div class="similar-content">
                        <h5>{{ $item->name }}</h5>

                        <div class="similar-price">
                            {{ number_format($item->price - $item->discount,2) }} DH
                        </div>

                        <a href="{{ route('products.show', ['id'=>$item->id,'slug'=>$item->slug]) }}">
                            Voir
                        </a>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

<script>
// THUMBNAILS
document.querySelectorAll('.thumb').forEach((img,i)=>{
    if(i===0) img.classList.add('active');
    img.addEventListener('click',()=>{
        document.getElementById('mainImage').src = img.dataset.src;
        document.querySelectorAll('.thumb').forEach(t=>t.classList.remove('active'));
        img.classList.add('active');
    });
});

// TOAST
function toast(msg, type='dark'){
    const t = document.createElement("div");
    t.className = "toast-notification show";
    t.style.background = type==='success'? 'var(--success)' :
                         type==='danger'? 'var(--danger)' : 'var(--dark)';
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(()=> t.classList.remove('show'), 2500);
    setTimeout(()=> t.remove(), 3000);
}

// AJOUT AU PANIER AJAX
document.querySelectorAll('.add-to-cart').forEach(form=>{
    form.addEventListener('submit', e=>{
        e.preventDefault();
        const qtyInput = document.querySelector('input[name="quantity"]');
        const quantity = qtyInput ? qtyInput.value : 1;

        const productId = form.querySelector('[name="product_id"]').value;

        fetch(form.action, {
            method:'POST',
            headers:{
                'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                'Content-Type': 'application/json',
                'Accept':'application/json'
            },
            body: JSON.stringify({ product_id: productId, quantity: quantity })
        }).then(res=>res.json())
          .then(data=>{
            toast(data.message ?? 'Produit ajouté au panier !','success');
        }).catch(()=>{
            toast('Erreur, réessayez.','danger');
        });
    });
});

// FAVORIS AJAX
document.querySelectorAll('.toggle-fav').forEach(form => {
    form.addEventListener('submit', e => {
        e.preventDefault();
        const btn = form.querySelector('.heart-btn');

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.action === 'added') {
                btn.textContent = '♥';
                toast(data.message, 'success');
            } else if (data.action === 'removed') {
                btn.textContent = '♡';
                toast(data.message, 'dark');
            }
        })
        .catch(() => {
            toast('Erreur favoris', 'danger');
        });
    });
});

</script>

@endsection
