@extends('layouts.fronts')

@section('content')

<style>
/* ================= VARIABLES ================= */
:root{
    --black:#0a0a0a;
    --white:#ffffff;
    --light:#ececec;
    --beige:#f5f5f0;
}

/* ================= GLOBAL ================= */
body{
    font-family:'Jost',sans-serif;
    color:var(--black);
    background:var(--light);
    letter-spacing:0.5px;
}

/* ================= HERO ================= */
.hero{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:60px;
    padding:100px 80px;
    background:var(--beige);
}

.hero-content{
    flex:1;
    max-width:520px;
}

.hero-content h1{
    font-family:'Jost',sans-serif;
    font-size:48px;
    line-height:1.2;
    margin : 0px 50px;
    text-transform:uppercase;
    letter-spacing:0.2px;
    margin-bottom:24px;
}

.hero-content h3{
    font-family:'Jost',sans-serif;
    font-size:17px;
    line-height:1.2;
    text-transform:uppercase;
    letter-spacing:2px;
    margin-bottom:24px;
}

.hero-content p{
    font-size:15px;
    line-height:1.8;
    color:#333;
    text-transform:uppercase;
    font-family:'Jost',sans-serif;
    letter-spacing:2px;
    margin-bottom:40px;
}

.hero-btn{
    display:inline-block;
    padding:15px 36px;
    margin:10px 50px;
    background:#000;
    color:#fff;
    text-decoration:none;
    font-weight:600;
    text-transform:uppercase;
    font-family:'Jost',sans-serif;
    font-size:16px;
    line-height:1.2;
    letter-spacing:2px;
    border-radius:4px;
    transition:.3s;
}

.hero-btn:hover{
    background:#222;
}

.hero-image{
    flex:1;
    display:flex;
    justify-content:center;
}

.hero-image img{
    max-width:500px;
    width:100%;
    height:auto;
    object-fit:contain;
}

/* ================= SECTIONS ================= */
.section{
    padding:90px 70px;
}

.section-title{
    font-family:'Jost',sans-serif;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#333;
    text-align:center;
    font-size:30px;
    font-weight:600;
    margin-bottom:60px;
}

/* ================= CATEGORIES ================= */
.categories-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:24px;
}

.category-card{
    position:relative;
    overflow:hidden;
    border-radius:10px;
}

.category-card img{
    width:100%;
    height:260px;
    object-fit:cover;
    transition:.6s;
}

.category-card:hover img{
    transform:scale(1.08);
}

.category-card span{
    position:absolute;
    bottom:18px;
    left:18px;
    padding:8px 16px;
    font-size:18px;
    font-weight:500;
    color:#fff;
    background:rgba(0,0,0,.55);
    border-radius:4px;
}

/* ================= PRODUCTS ================= */
.products-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:26px;
}

.product-card{
    background:#fff;
    overflow:hidden;
    transition:.4s;
}

.product-card:hover{
    transform:translateY(-8px);
}

.product-image{
    aspect-ratio:4/5;
    overflow:hidden;
    background:#f6f6f6;
    position:relative;
}

.product-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.6s;
}

.product-card:hover img{
    transform:scale(1.07);
}

.product-badge{
    position:absolute;
    top:12px;
    left:12px;
    padding:5px 10px;
    font-size:11px;
    font-weight:600;
    background:#000;
    color:#fff;
    text-transform:uppercase;
}

.product-body{
    padding:16px;
    text-align:center;
}

.product-title{
    font-family:'Playfair Display',serif;
    font-size:15px;
    margin-bottom:6px;
}

.price{
    font-size:14px;
    font-weight:600;
}

.cta-btn{
    display:inline-block;
    margin-top:12px;
    padding:9px 22px;
    background:#000;
    color:#fff;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    border-radius:4px;
}

.cta-btn:hover{
    background:#333;
}
/* ===========================
   PRODUCTS GRID
=========================== */
.products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

/* ===========================
   PRODUCT CARD
=========================== */
.product-card {
    background: #fff;
    border-radius: 0;
    overflow: hidden;
    position: relative;
    box-shadow: none;
    transition: transform .45s ease;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-8px);
}

/* BADGES */
.badge {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 5px 10px;
    font-size: 10px;
    font-weight: 600;
    color: #fff;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    transform: rotate(-5deg);
    z-index: 10;
}

.price-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-bottom: 2px;
}

.badge-discount {
    background: #e74c3cff;
}
.price-badge {
    position: static;
    transform: none;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.badge-new {
    background:  #363434ff;
    color: #dcdcdc;
    font-size: 10px;
    font-weight: 600;
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
}


/* IMAGE SLIDER */
/* =========================
   PRODUCT IMAGE
========================= */
.product-image {
    width: 100%;
    aspect-ratio: 4 / 5;
    overflow: hidden;
    position: relative;
    background: #f6f6f6;
}

/* IMAGE SLIDER */
.product-image .slider img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* couvre le container sans déformation */
    transition: transform 0.5s ease, filter 0.5s ease;
}

/* ZOOM AU HOVER */
.product-card:hover .product-image .slider img {
    transform: scale(1.05);
    filter: brightness(1.05);
}

/* OPTIONNEL : overlay subtil au hover */
.product-card:hover .product-image::after {
    content: '';
    position: absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.03);
    pointer-events: none;
}


.slider {
    display: flex;
    transition: transform 0.5s ease;
    height: 100%;
}

.slider img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    flex-shrink: 0;
    transition: transform .6s ease;
}

/* ACTION BUTTONS */
.product-actions {
    position: absolute;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    opacity: 0;
    transition: opacity 0.3s;
}

.product-card:hover .product-actions {
    opacity: 1;
}

.action-btn {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #fff;
    border: none;
    font-size: 14px;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    transition: 0.3s;
}

.action-btn:hover {
    background: #000;
    color: #fff;
}

/* PRODUCT BODY */
.product-body {
    padding: 12px;
    text-align: center;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.product-title {
    font-family: 'Playfair Display', serif;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 3px;
    line-height: 1.2;
    color: #111;
}

.product-meta {
    font-size: 11px;
    color: #666;
    margin-bottom: 6px;
}

.price {
    font-size: 13px;
    font-weight: 600;
    color: #111;
}

.old-price {
    font-size: 10px;
    color: #999;
    text-decoration: line-through;
    margin-left: 4px;
}

.btn-view {
    margin-top: 6px;
    padding: 5px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 11px;
    background: #111;
    color: #fff;
    border: 1px solid #111;
    transition: 0.3s;
}

.btn-view:hover {
    background: #999;
    color: #fff;
}

/* ================= BRANDS ================= */
.brands{
    display:flex;
    justify-content:center;
    gap:40px;
    flex-wrap:wrap;
}

.brand-logo img{
    height:65px;
    filter:grayscale(100%);
    transition:.3s;
}

.brand-logo:hover img{
    filter:none;
    transform:scale(1.1);
}

/* ================= RESPONSIVE ================= */
@media(max-width:1200px){
    .categories-grid,.products-grid{grid-template-columns:repeat(3,1fr);}
}
@media(max-width:900px){
    .hero{flex-direction:column-reverse;text-align:center;padding:70px 30px;}
    .categories-grid,.products-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:600px){
    .categories-grid,.products-grid{grid-template-columns:1fr;}
}
/* RESPONSIVE */
@media (max-width: 1200px) { .products-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 900px) { .products-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px) {
    .products-grid { grid-template-columns: 1fr; }
    .filter-bar { flex-direction: column; align-items: stretch; }
}

</style>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-content">
        <h1>
            PureAura  
        </h1><br>
        <h3>
            Découvrez notre collection exclusive de produits de beauté haut de gamme.
        </h3><br>

        <p>
        Une sélection exclusive de cosmétiques, parfums et soins d’exception.
        L’élégance et la qualité réunies en un seul lieu.
    </p>

        <a href="{{ route('products.display') }}" class="hero-btn">
            Découvrir la boutique
        </a>
    </div>


    <div class="hero-image">
        <img src="https://i.pinimg.com/736x/8d/81/7b/8d817b3e18821187004c04bfb3ba042b.jpg" alt="Pure Aura">
    </div>
</section>

<!-- ================= CATEGORIES ================= -->
<section class="section">
    <div class="section-title">Nos Catégories</div>
    <div class="categories-grid">
        @foreach($categories as $category)
            <div class="category-card">
                <img src="{{ asset($category->image ?? 'uploads/placeholder.jpg') }}">
                <span>{{ $category->name }}</span>
            </div>
        @endforeach
    </div>
</section>

<!-- ================= PRODUITS EN VEDETTE ================= -->
<section class="section">
    <div class="section-title">Nos Produits en Védette  </div>
    <div id="products-grid" class="products-grid">
        @include('products.partials.products_grid', ['products' => $products])
    </div>

    <div style="text-align:center;margin-top:40px;font-size:16px;">
        <a href="{{ route('products.display') }}" class="hero-btn">
            Visiter la boutique
        </a>
    </div>
</section>


<!-- ================= BRANDS ================= -->
<section class="section">
    <div class="section-title">Nos Marques</div>
    <div class="brands">
        @foreach($brands as $brand)
            <div class="brand-logo">
                <img src="{{ asset($brand->image ?? 'uploads/placeholder.jpg') }}" alt="{{ $brand->name }}">
            </div>
        @endforeach
    </div>
</section>
<script>
    /* ===========================
   SLIDER AUTO ON HOVER
=========================== */
document.querySelectorAll('[data-slider]').forEach(card => {
    const slider = card.querySelector('.slider');
    let index = 0;
    let timer;

    card.addEventListener('mouseenter', () => {
        if(slider.children.length <= 1) return;
        timer = setInterval(() => {
            index = (index + 1) % slider.children.length;
            slider.style.transform = `translateX(-${index*100}%)`;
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
