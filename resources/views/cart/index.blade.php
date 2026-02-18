@extends('layouts.fronts')

@section('title','Mon Panier')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
:root{
    --dark:#111;
    --gray:#777;
    --light:#f6f6f6;
    --white:#fff;
    --gold:#c9a44c;
    --gold-hover:#b5913c;
    --danger:#e74c3c;
    --shadow: rgba(0,0,0,0.08);
}

/* CONTAINER */
.cart-container{
    max-width:1200px;
    margin:auto;
    padding:60px 20px;
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
    background:var(--light);
}

/* HISTORY BUTTON */
.history-btn-container {
    width: 100%;
    display: flex;
    justify-content: flex-end;
    margin-bottom: 30px;
}
.history-btn {
    padding: 12px 22px;
    background: var(--gold);
    color: var(--white);
    text-decoration: none;
    border-radius: 10px;
    font-weight:700;
    text-transform: uppercase;
    font-size:14px;
    box-shadow: 0 4px 12px var(--shadow);
    transition: all .3s ease;
}
.history-btn:hover {
    background: var(--gold-hover);
    transform: translateY(-2px);
}

/* PRODUCT CARD */
.cart-item{
    display:grid;
    grid-template-columns:100px 1fr auto;
    gap:15px;
    align-items:center;
    background:var(--white);
    padding:20px;
    border-radius:15px;
    box-shadow:0 4px 12px var(--shadow);
    transition:.3s;
}
.cart-item:hover{
    transform:translateY(-3px);
}

/* IMAGE */
.cart-item img{
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:12px;
    border:1px solid #eee;
}

/* INFO */
.product-name{
    font-weight:700;
    font-size:16px;
    color:var(--dark);
    text-decoration:none;
}
.product-brand{
    color:var(--gray);
    font-size:13px;
}
.price{
    color:var(--gold);
    font-weight:700;
    margin-top:5px;
}

/* RIGHT */
.cart-right{
    text-align:right;
}
.qty-container{
    display:flex;
    align-items:center;
    gap:5px;
    justify-content:flex-end;
    margin-bottom:8px;
}
.qty{
    min-width:30px;
    text-align:center;
    font-weight:600;
}

/* SUBTOTAL */
.subtotal{
    font-weight:700;
    margin-top:5px;
}

/* DELETE */
.remove-item{
    color:var(--danger);
    font-size:20px;
    cursor:pointer;
    transition:.3s;
}
.remove-item:hover{
    transform:scale(1.3);
}

/* SUMMARY */
.cart-summary-box{
    background:var(--white);
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 12px var(--shadow);
    position:sticky;
    top:20px;
}
.summary-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
}
.summary-row.total{
    font-size:18px;
    font-weight:700;
}
.cart-summary-box a{
    display:block;
    margin-top:20px;
    padding:12px;
    text-align:center;
    background:var(--gold);
    color:var(--white);
    text-decoration:none;
    border-radius:10px;
    font-weight:700;
    transition:.3s;
}
.cart-summary-box a:hover{
    background:var(--gold-hover);
}

/* EMPTY CART CENTERED */
.empty-cart{
    grid-column:1/-1;
    min-height:70vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.empty-cart-box {
    background: #fff;
    padding: 60px 50px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    animation: fadeUp 0.8s ease forwards;
    max-width: 500px;
}

.empty-icon {
    font-size: 80px;
    color: #ccc;
    margin-bottom: 20px;
}

.empty-cart-box h2 {
    font-size: 28px;
    letter-spacing: 2px;
    margin-bottom: 15px;
    color: #111;
}

.empty-cart-box p {
    font-size: 15px;
    color: #666;
    line-height: 1.7;
    margin-bottom: 30px;
}

.shop-btn {
    display: inline-block;
    padding: 14px 40px;
    background: #111;
    color: #fff;
    text-decoration: none;
    letter-spacing: 3px;
    font-size: 13px;
    transition: 0.4s;
}

.shop-btn:hover {
    background: #000;
    letter-spacing: 5px;
}

/* TOAST */
.toast-notification{
    position:fixed;
    top:20px;
    right:20px;
    background:var(--dark);
    color:var(--white);
    padding:15px 25px;
    border-radius:6px;
    z-index:9999;
}

/* animation */
@keyframes fadeUp {
    from {opacity:0; transform:translateY(30px);}
    to {opacity:1; transform:translateY(0);}
}

@media(max-width:900px){
    .cart-container{grid-template-columns:1fr;}
    .cart-summary-box{position:static;margin-top:20px;}
    .history-btn-container{justify-content:center;margin-bottom:25px;}
}
</style>

<div class="history-btn-container">
    <a href="{{ route('orders.history') }}" class="history-btn">Historique</a>
</div>

@php
$cartSubtotal = $cartItems->sum(fn($item)=>($item->product->price - $item->product->discount) * $item->quantity);
$shippingFee = 25;
@endphp

<div class="cart-container">

@if($cartItems->count() == 0)

    <div class="empty-cart">
        <div class="empty-cart-box">
            <i class="fa fa-shopping-bag empty-icon"></i>
            <h2>Votre panier est vide</h2>
            <p>
                Il semble que vous n’ayez encore ajouté aucun produit.<br>
                Découvrez nos produits premium et faites-vous plaisir !
            </p>
            <a href="{{ route('products.display') }}" class="shop-btn">
                Continuer vos achats
            </a>
        </div>
    </div>

@else

    <div class="cart-items">

        @foreach($cartItems as $item)
        @php
            $product = $item->product;
            $price = $product->price - $product->discount;
        @endphp

        <div class="cart-item" data-id="{{ $product->id }}" data-price="{{ $price }}" data-stock="{{ $product->quantity }}">
            <img src="{{ asset($product->image1) }}" alt="">

            <div>
                <a href="{{ route('products.show',['id'=>$product->id,'slug'=>$product->slug]) }}" class="product-name">
                    {{ $product->name }}
                </a>
                <div class="product-brand">{{ $product->brand->name ?? 'Sans marque' }}</div>
                <div class="price">{{ number_format($price,2) }} DH</div>
            </div>

            <div class="cart-right">
                <div class="qty-container">
                    <span>Quantité : </span>
                    <div class="qty">{{ $item->quantity }}</div>
                </div>

                <div class="subtotal item-subtotal">
                    {{ number_format($price * $item->quantity,2) }} DH
                </div>

                <div class="remove-item">
                    <i class="fa-solid fa-trash"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="cart-summary-box">
        <h3>Résumé</h3>

        <div class="summary-row">
            <span>Sous-total</span>
            <span id="sub-total">{{ number_format($cartSubtotal,2) }} DH</span>
        </div>

        <div class="summary-row">
            <span>Livraison</span>
            <span id="shipping-fee">{{ number_format($shippingFee,2) }} DH</span>
        </div>

        <div class="summary-row total">
            <span>Total</span>
            <span id="grand-total">{{ number_format($cartSubtotal + $shippingFee,2) }} DH</span>
        </div>

        <a href="{{ route('checkout') }}">Valider commande</a>
    </div>

@endif

</div>

@endsection

@section('scripts')
<script>
/* JS IDENTIQUE À TON CODE (non modifié) */
function toast(msg){
    const t=document.createElement("div");
    t.className="toast-notification";
    t.textContent=msg;
    document.body.appendChild(t);
    setTimeout(()=>t.remove(),2500);
}

function updateTotals(){
    let subTotal=0;
    document.querySelectorAll(".cart-item").forEach(row=>{
        const price=parseFloat(row.dataset.price);
        const qty=parseInt(row.querySelector(".qty").textContent);
        subTotal+=price*qty;
    });
    document.getElementById("sub-total").textContent=subTotal.toFixed(2)+" DH";
    const shipping=parseFloat(document.getElementById("shipping-fee").textContent);
    document.getElementById("grand-total").textContent=(subTotal+shipping).toFixed(2)+" DH";
}

document.addEventListener("click",function(e){
    const row = e.target.closest(".cart-item");
    if(!row) return;

    if(e.target.closest(".remove-item")){
        row.remove();
        updateTotals();
        if(document.querySelectorAll(".cart-item").length===0){
            location.reload();
        }
    }
});
</script>
@endsection
