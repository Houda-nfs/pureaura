@extends('layouts.fronts')

@section('title','Checkout')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
:root{
    --dark:#111;
    --gray:#777;
    --light:#f6f6f6;
    --white:#fff;
    --gold:#c9a44c;
}

/* CONTAINER */
.checkout-container{
    max-width:1000px;
    margin:auto;
    padding:40px 15px;
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
    animation:fadeIn .8s ease-in-out;
}

/* CARD */
.checkout-card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
}

/* TITLES */
.checkout-card h3{
    margin-bottom:15px;
    border-bottom:1px solid #eee;
    padding-bottom:8px;
    font-size:18px;
}

/* FORM */
.form-group{
    margin-bottom:12px;
}
.form-group label{
    font-weight:600;
    display:block;
    margin-bottom:4px;
    font-size:14px;
}
.form-group input, textarea, select{
    width:100%;
    padding:8px 10px;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:14px;
}
.form-group input:focus, select:focus, textarea:focus{
    outline:none;
    border-color:var(--dark);
}

/* PAYMENT BOXES */
.payment-box{
    background:#f9f9f9;
    padding:10px;
    border-radius:10px;
    margin-top:10px;
    display:none;
}

/* SUMMARY */
.order-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:8px;
    font-size:13px;
}
.order-item i{
    margin-right:6px;
    color:var(--gold);
}
.total-row{
    font-size:16px;
    font-weight:700;
}

/* BUTTON */
.checkout-btn{
    margin-top:15px;
    width:100%;
    padding:10px;
    background:black;
    color:white;
    border:none;
    border-radius:8px;
    font-size:14px;
    cursor:pointer;
    transition:.3s;
}
.checkout-btn:hover{
    background:#333;
    transform:scale(1.02);
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

@media(max-width:900px){
    .checkout-container{grid-template-columns:1fr;}
}

/* TOAST */
.toast-notification{
    position:fixed;
    top:20px;
    right:20px;
    background:var(--dark);
    color:white;
    padding:12px 20px;
    border-radius:6px;
    z-index:1000;
    animation:slideIn .3s ease;
}
@keyframes slideIn{
    from{transform:translateX(100%); opacity:0;}
    to{transform:translateX(0); opacity:1;}
}
</style>

<div class="checkout-container">
    @if(session('error'))
        <div class="toast-notification">
            {{ session('error') }}
        </div>
    @endif
    <!-- LEFT -->
    <div class="checkout-card">
        <h3><i class="fa fa-truck"></i> Livraison & Paiement</h3>

        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
            @csrf

            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="name" required value="{{ auth()->user()->name ?? '' }}">
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="phone" required>
            </div>

            <div class="form-group">
                <label>Adresse</label>
                <textarea name="address" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="city" required>
            </div>

            <div class="form-group">
                <label>Méthode de paiement</label>
                <select name="payment_method" id="payment-method" required>
                    <option value="cod">Paiement à la livraison</option>
                    <option value="card">Carte bancaire</option>
                    <option value="paypal">PayPal</option>
                </select>
            </div>

            <!-- CARD PAYMENT -->
            <div class="payment-box" id="card-payment">
                <div class="form-group">
                    <label>Nom sur la carte</label>
                    <input type="text" placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label>Numéro de carte</label>
                    <input type="text" placeholder="1234 5678 9012 3456">
                </div>
                <div class="form-group">
                    <label>Date expiration</label>
                    <input type="text" placeholder="MM/YY">
                </div>
                <div class="form-group">
                    <label>CVV</label>
                    <input type="password" placeholder="123">
                </div>
            </div>

            <!-- PAYPAL PAYMENT -->
            <div class="payment-box" id="paypal-payment">
                <div class="form-group">
                    <label>Email PayPal</label>
                    <input type="email" placeholder="exemple@email.com">
                </div>
                <div class="form-group">
                    <label>Nom sur le compte PayPal</label>
                    <input type="text" placeholder="John Doe">
                </div>
            </div>

            <button class="checkout-btn" type="submit">
                <i class="fa fa-lock"></i> Confirmer la commande
            </button>
        </form>
    </div>

    <!-- RIGHT -->
    <div class="checkout-card">
        <h3><i class="fa fa-receipt"></i> Votre commande</h3>

        @php
            $subtotal = $cartItems->sum(fn($item)=>($item->product->price-$item->product->discount)*$item->quantity);
            $shipping = 25;
        @endphp

        @foreach($cartItems as $item)
        <div class="order-item">
            <span><i class="fa fa-box"></i> {{ $item->product->name }} x{{ $item->quantity }}</span>
            <span>{{ number_format(($item->product->price-$item->product->discount)*$item->quantity,2) }} DH</span>
        </div>
        @endforeach

        <hr>

        <div class="order-item">
            <span>Sous-total</span>
            <span>{{ number_format($subtotal,2) }} DH</span>
        </div>

        <div class="order-item">
            <span>Livraison</span>
            <span>{{ number_format($shipping,2) }} DH</span>
        </div>

        <div class="order-item total-row">
            <span>Total</span>
            <span>{{ number_format($subtotal+$shipping,2) }} DH</span>
        </div>
    </div>

</div>

@endsection

@section('scripts')
@php
    $cartArray = $cartItems->map(function($i){
        return [
            'id' => $i->product->id,
            'quantity' => $i->quantity,
            'name' => $i->product->name
        ];
    })->toArray();
@endphp

<script>
// Toast helper
function toast(msg){
    const t = document.createElement("div");
    t.className = "toast-notification";
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(()=>t.remove(), 2500);
}

// Show payment forms dynamically
const paymentSelect = document.getElementById('payment-method');
const cardBox = document.getElementById('card-payment');
const paypalBox = document.getElementById('paypal-payment');

function updatePaymentBoxes(){
    const val = paymentSelect.value;
    cardBox.style.display = val==='card' ? 'block' : 'none';
    paypalBox.style.display = val==='paypal' ? 'block' : 'none';
}
paymentSelect.addEventListener('change', updatePaymentBoxes);
updatePaymentBoxes(); // initial check

// Cart items in JS
const cartItems = @json($cartArray);

// Check stock before submission
document.getElementById('checkout-form').addEventListener('submit', function(e){
    e.preventDefault();
    const form = this;

    const promises = cartItems.map(item =>
        fetch("{{ route('cart.checkStock') }}", {
            method:"POST",
            headers:{
                "Content-Type":"application/x-www-form-urlencoded",
                "X-CSRF-TOKEN":"{{ csrf_token() }}"
            },
            body:new URLSearchParams({ product_id: item.id })
        }).then(res=>res.json())
    );

    Promise.all(promises).then(results=>{
        let stockOk = true;
        results.forEach((res, index)=>{
            if(cartItems[index].quantity > res.stock){
                toast("Stock insuffisant pour " + cartItems[index].name);
                stockOk = false;
            }
        });

        if(stockOk){
            form.submit();
        }
    });
});
</script>
@endsection
