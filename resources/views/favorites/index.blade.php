@extends('layouts.fronts')

@section('title','Mes Favoris')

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

/* PAGE CONTAINER */
.favorites-page{
    max-width:1200px;
    margin:auto;
    padding:80px 20px;
    min-height:60vh;
}

.favorites-page h2{
    font-size:28px;
    font-weight:700;
    text-transform:uppercase;
    margin-bottom:40px;
    text-align:center;
    color:var(--dark);
}

/* COUNT */
.favorites-count{
    text-align:center;
    font-size:14px;
    color:var(--gray);
    margin-bottom:30px;
}

/* GRID */
.favorites-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:25px;
}

/* CARD */
.favorite-card{
    background:var(--white);
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
    transition:all .35s ease;
    display:flex;
    flex-direction:column;
    position:relative;
}
.favorite-card:hover{
    transform:translateY(-6px);
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

/* IMAGE */
.favorite-image{
    position:relative;
    width:100%;
    height:200px;
    overflow:hidden;
    background:var(--light);
}
.favorite-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform .4s ease;
}
.favorite-card:hover img{
    transform:scale(1.05);
}

/* HEART BUTTON */
.remove-favorite-btn{
    position:absolute;
    top:10px;
    right:10px;
    width:32px;
    height:32px;
    border-radius:50%;
    background:rgba(255,255,255,.95);
    border:none;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:16px;
    transition:all .3s ease;
    z-index:10;
    box-shadow:0 2px 8px rgba(0,0,0,.15);
    color:var(--danger);
}
.remove-favorite-btn:hover{
    background:var(--danger);
    transform:scale(1.2);
    color:white;
    animation: pulseHeart 0.6s ease;
}
.remove-favorite-btn i{
    font-size:16px;
    transition: color .3s ease, transform .3s ease;
}

/* HEART PULSE ANIMATION */
@keyframes pulseHeart {
    0% { transform: scale(1); }
    50% { transform: scale(1.3); }
    100% { transform: scale(1); }
}

/* CONTENT */
.favorite-content{
    padding:16px;
    text-align:center;
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}
.favorite-content h5{
    font-size:15px;
    font-weight:600;
    margin-bottom:8px;
    line-height:1.4;
    color:var(--dark);
    min-height:42px;
    display:-webkit-box;
    -webkit-box-orient:vertical;
    overflow:hidden;
}
.favorite-price{
    font-size:18px;
    font-weight:700;
    color:var(--gold);
}
.favorite-price.has-discount{
    display:flex;
    gap:8px;
    justify-content:center;
    align-items:center;
}
.favorite-price .original-price{
    font-size:14px;
    color:var(--gray);
    text-decoration:line-through;
    font-weight:400;
}

/* EMPTY FAVORITES */
.empty-favorites{
    grid-column:1/-1;
    min-height:70vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.empty-favorites-box {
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

.empty-favorites-box h2 {
    font-size: 28px;
    letter-spacing: 2px;
    margin-bottom: 15px;
    color: #111;
}

.empty-favorites-box p {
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

/* REMOVE CARD ANIMATION */
@keyframes fadeOut {
    from {opacity:1; transform:scale(1);}
    to {opacity:0; transform:scale(0.8);}
}
.favorite-card.removing{
    animation: fadeOut .4s ease forwards;
}

@media(max-width:900px){
    .favorites-grid{
        grid-template-columns:repeat(auto-fill,minmax(160px,1fr));
        gap:15px;
    }
    .favorite-image{height:160px;}
    .favorite-content h5{font-size:13px; min-height:38px;}
    .favorite-price{font-size:16px;}
}
@media(max-width:600px){
    .favorites-page{padding:60px 15px;}
    .favorites-page h2{font-size:22px;}
    .favorites-grid{grid-template-columns:repeat(2,1fr);}
}
</style>

<div class="favorites-page">
    <h2>Mes Favoris</h2>

    @if($favorites->count())
        <div class="favorites-count">
            {{ $favorites->count() }} {{ $favorites->count() > 1 ? 'produits' : 'produit' }}
        </div>

        <div class="favorites-grid">
            @foreach($favorites as $item)
                @if($item->product)
                    <div class="favorite-card" data-id="{{ $item->product->id }}">
                        <div class="favorite-image">
                            <img src="{{ asset($item->product->image1 ?? 'images/no-image.png') }}" 
                                 alt="{{ $item->product->name }}">
                            <button class="remove-favorite-btn" data-id="{{ $item->product->id }}" title="Retirer des favoris">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </div>

                        <div class="favorite-content">
                            <h5>{{ $item->product->name }}</h5>
                            <div class="favorite-price {{ $item->product->discount > 0 ? 'has-discount' : '' }}">
                                @if($item->product->discount > 0)
                                    <span class="original-price">{{ number_format($item->product->price,2) }} DH</span>
                                    <span class="final-price">{{ number_format($item->product->price - $item->product->discount,2) }} DH</span>
                                @else
                                    {{ number_format($item->product->price,2) }} DH
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="empty-favorites">
            <div class="empty-favorites-box">
                <i class="fa-solid fa-heart-crack empty-icon"></i>
                <h2>Vous n'avez aucun produit dans vos favoris</h2>
                <p>
                    Il semble que vous n’ayez encore ajouté aucun produit.<br>
                    Découvrez nos produits et ajoutez-les à vos favoris !
                </p>
                <a href="{{ route('products.display') }}" class="shop-btn">
                    Continuer vos achats
                </a>
            </div>
        </div>
    @endif
</div>

@endsection

@section('scripts')
<script>
function showToast(message){
    const toast=document.createElement("div");
    toast.className="toast-notification";
    toast.textContent=message;
    document.body.appendChild(toast);
    setTimeout(()=>toast.remove(),2500);
}

// Supprimer un favori
document.querySelectorAll('.remove-favorite-btn').forEach(btn=>{
    btn.addEventListener('click', function(e){
        e.preventDefault();
        const card = this.closest('.favorite-card');
        const productId = this.dataset.id;
        const icon = this.querySelector('i');

        icon.classList.toggle('fa-solid');
        icon.classList.toggle('fa-regular');

        if(!confirm('Voulez-vous vraiment retirer ce produit de vos favoris ?')) return;

        card.classList.add('removing');

        fetch("{{ route('favorites.toggle', ':id') }}".replace(':id', productId), {
            method:'POST',
            headers:{
                'Content-Type':'application/json',
                'X-CSRF-TOKEN':'{{ csrf_token() }}'
            },
            body:JSON.stringify({product_id:productId})
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success){
                setTimeout(()=>{
                    card.remove();
                    const remaining = document.querySelectorAll('.favorite-card').length;
                    if(remaining===0) location.reload();
                    showToast('Produit retiré des favoris');
                },400);
            }else{
                card.classList.remove('removing');
                showToast('Erreur lors de la suppression');
            }
        })
        .catch(err=>{
            console.error(err);
            card.classList.remove('removing');
            showToast('Une erreur est survenue');
        });
    });
});
</script>
@endsection
