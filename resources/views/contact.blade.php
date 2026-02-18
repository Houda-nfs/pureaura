@extends('layouts.fronts')

@section('content')

<!-- Font Awesome -->
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ================= VARIABLES ================= */
:root{
    --black:#0b0b0b;
    --white:#ffffff;
    --light:#f2f2f2;
    --beige:#f7f6f3;
    --primary:#000;
    --secondary:#1c1c1c;
    --gold:#c8a75a;
    --success:#e6f4ea;
    --success-text:#1e4620;
    --error:#fdecea;
    --error-text:#611a15;
}

/* ================= GLOBAL ================= */
body{
    font-family:'Jost',sans-serif;
    background:var(--light);
    color:var(--black);
    letter-spacing:.6px;
}

/* ================= HERO ================= */
.contact-hero{
    position:relative;
    height:70vh;
    background:url('https://i.pinimg.com/736x/9c/24/4f/9c244f29cb7a6c69d2f9b726d1e59b6b.jpg')
    center/cover no-repeat;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:100px;
}

.contact-hero::before{
    content:'';
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.55);
}

.hero-content{
    position:relative;
    text-align:center;
    color:#fff;
    max-width:800px;
    padding:0 20px;
}

.hero-content h1{
    font-size:60px;
    font-weight:700;
    letter-spacing:3px;
    text-transform:uppercase;
    margin-bottom:20px;
}

.hero-content span{
    display:block;
    width:80px;
    height:2px;
    background:var(--gold);
    margin:20px auto;
}

.hero-content p{
    font-size:17px;
    line-height:1.8;
    opacity:.9;
}

/* ================= SECTION ================= */
.section{
    padding:100px 70px;
}

/* ================= GRID ================= */
.contact-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:80px;
    align-items:flex-start;
}

/* ================= INFOS ================= */
.contact-info h2{
    font-size:30px;
    margin-bottom:25px;
    text-transform:uppercase;
}

.contact-info p{
    font-size:15px;
    line-height:1.9;
    color:#333;
    margin-bottom:40px;
}

.contact-item{
    display:flex;
    gap:15px;
    margin-bottom:25px;
}

.contact-item i{
    font-size:18px;
    color:var(--gold);
    margin-top:4px;
}

.contact-item div span{
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:1.2px;
    color:#777;
}

.contact-item div strong{
    font-size:15px;
    font-weight:500;
}

/* ================= FORM ================= */
.contact-form{
    background:#fff;
    padding:60px 50px;
    border-radius:16px;
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
}

.input-group{
    position:relative;
    margin-bottom:25px;
}

.input-group i{
    position:absolute;
    top:50%;
    left:15px;
    transform:translateY(-50%);
    color:#aaa;
}

.input-group input,
.input-group textarea{
    width:100%;
    padding:16px 18px 16px 45px;
    border:1px solid #ddd;
    font-size:14px;
    border-radius:8px;
    background:#fafafa;
    transition:.3s;
}

.input-group input:focus,
.input-group textarea:focus{
    outline:none;
    border-color:var(--gold);
    background:#fff;
}

textarea{
    min-height:150px;
}

/* ================= BUTTON ================= */
.contact-btn{
    width:100%;
    padding:16px;
    background:var(--primary);
    color:#fff;
    text-transform:uppercase;
    letter-spacing:1.5px;
    font-size:13px;
    border:none;
    border-radius:3px;
    cursor:pointer;
    transition:.4s;
}

.contact-btn:hover{
    background:var(--secondary);
}

/* ================= ALERT ================= */
.alert{
    padding:16px 20px;
    border-radius:10px;
    margin-bottom:25px;
    font-size:14px;
}

.alert-success{
    background:var(--success);
    color:var(--success-text);
}

.alert-error{
    background:var(--error);
    color:var(--error-text);
}

/* ================= MAP ================= */
.map{
    margin-top:120px;
    border-radius:20px;
    overflow:hidden;
    filter:grayscale(100%);
}

/* ================= RESPONSIVE ================= */
@media(max-width:900px){
    .contact-grid{
        grid-template-columns:1fr;
    }
    .contact-hero h1{
        font-size:42px;
    }
}
</style>

<!-- ================= HERO ================= -->
<section class="contact-hero">
    <div class="hero-content">
        <h1>Contact</h1>
        <span></span>
        <p>
            Une question, une demande ou une collaboration ?
            L’équipe <strong>PureAura</strong> est à votre écoute.
        </p>
    </div>
</section>

<!-- ================= CONTACT ================= -->
<section class="section">
    <div class="contact-grid">

        <!-- INFOS -->
        <div class="contact-info">
            <h2>PureAura</h2>
            <p>
                PureAura sélectionne des produits de beauté et parfums
                haut de gamme pour révéler votre élégance naturelle.
            </p>

            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <span>Email</span>
                    <strong>contact@pureaura.ma</strong>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <div>
                    <span>Téléphone</span>
                    <strong>+212 6 00 00 00 00</strong>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-location-dot"></i>
                <div>
                    <span>Adresse</span>
                    <strong>Salé, Maroc</strong>
                </div>
            </div>
        </div>

        <!-- FORM -->
        <div class="contact-form">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="Nom complet" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Adresse email" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-pen"></i>
                    <input type="text" name="subject" placeholder="Sujet" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-comment"></i>
                    <textarea name="message" placeholder="Votre message..." required></textarea>
                </div>

                <button class="contact-btn">
                    Envoyer le message
                </button>
            </form>
        </div>
    </div>

    <!-- MAP -->
    <div class="map">
        <iframe
            src="https://www.google.com/maps?q=Sal%C3%A9%20Maroc&output=embed"
            width="100%" height="400"
            style="border:0;" loading="lazy">
        </iframe>
    </div>
</section>

@endsection
