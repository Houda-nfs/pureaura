<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>PUREAURA | Beauté et bien-être</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<style>
    /* =========================
   BODY
========================= */
body {
    font-family: 'Jost', sans-serif;
    background: #eee;
    margin: 0;
}

/* =========================
   HEADER
========================= */
header {
    padding: 20px 0;
    border-bottom: 1px solid #ddd;
}

.logo a {
    font-size: 32px;
    font-weight: 600;
    letter-spacing: 3px;
    text-decoration: none;
    color: #000;
    text-transform: uppercase;
}

/* =========================
   NAVBAR
========================= */
.nav {
    display: flex;
    gap: 30px;
    align-items: center;
    font-family: 'Jost', sans-serif;
}

.nav-link {
    text-decoration: none;
    color: #222;
    font-size: 15px;
    font-weight: 500;
    padding: 6px 0;
    transition: 0.3s;
    text-transform: uppercase;
    letter-spacing: 2px;
    display: inline-block;
}

.nav-link:hover {
    opacity: 0.6;
}

/* =========================
   DROPDOWN
========================= */
.dropdown {
    position: relative;
    font-family: 'Jost', sans-serif;
}

/* FULL SCREEN DROPDOWN */
.dropdown-menu {
    position: fixed;
    left: 0;
    top: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(12px);
    display: flex;
    gap: 30px;
    padding: 100px 80px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(30px);
    transition: opacity 0.35s ease, transform 0.35s ease, visibility 0.35s;
    z-index: 9999;
}

/* SHOW DROPDOWN */
.dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

/* =========================
   COLUMN
========================= */
.column {
    min-width: 170px;
}

/* TITLES H4 - maintenant hover & pointer */
.column h4 {
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 10px;
    letter-spacing: 1px;
    font-family: 'Jost', sans-serif;
    text-transform: uppercase;
    color: #111;
    border-bottom: 1px solid rgba(0,0,0,0.1);
    padding-bottom: 6px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.column h4:hover {
    color: #c9a44c;
    transform: translateX(4px);
}

/* LINKS - pas de hover */
.column a {
    display: block;
    text-decoration: none;
    color: #333;
    font-size: 13px;
    margin: 5px 0;
    padding: 2px 0;
    transition: all 0.3s ease;
    cursor: default; /* pas de pointer */
}

.column a:hover {
    color: #333;
    font-weight: normal;
    transform: none;
}

/* =========================
   TRIANGLE DECORATIF
========================= */
.dropdown-menu::before {
    content: "";
    position: absolute;
    top: 50px;
    left: 100px;
    width: 14px;
    height: 14px;
    background: #fff;
    transform: rotate(45deg);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 1200px) {
    .dropdown-menu {
        flex-wrap: wrap;
        gap: 20px;
        padding: 60px 40px;
    }
}

@media (max-width: 768px) {
    .dropdown-menu {
        flex-direction: column;
        padding: 40px 20px;
        height: auto;
    }

    .column {
        min-width: 100%;
    }

    .dropdown-menu::before {
        display: none;
    }
}

/* =========================
   ACCOUNT DROPDOWN
========================= */
.account-dropdown {
    position: relative;
    font-family: 'Jost', sans-serif;
}

.account-trigger {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.account-trigger img {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid rgba(0,0,0,0.25);
}

.account-trigger span {
    font-size: 13px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #111;
}

.account-menu {
    position: absolute;
    top: 140%;
    right: 0;
    width: 220px;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(0,0,0,0.08);
    box-shadow: 0 30px 60px rgba(0,0,0,0.18);
    opacity: 0;
    visibility: hidden;
    transform: translateY(12px);
    transition: all 0.35s ease;
    z-index: 999;
}

.account-dropdown:hover .account-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.account-header {
    text-align: center;
    padding: 18px 15px;
    border-bottom: 1px solid rgba(0,0,0,0.08);
}

.account-header img {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 10px;
}

.account-header p {
    font-size: 13px;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin: 0;
}

.account-menu a,
.account-menu button {
    display: block;
    width: 100%;
    padding: 14px 18px;
    font-size: 13px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    background: none;
    border: none;
    color: #111;
    text-align: left;
    text-decoration: none;
    transition: all 0.3s ease;
}

.account-menu a:hover,
.account-menu button:hover {
    background: rgba(0,0,0,0.05);
    padding-left: 24px;
    cursor: pointer;
}

.account-menu button {
    color: #8a0000;
}

.column .dropdown-item {
    display: block;
    text-decoration: none;
    color: #333;
    font-size: 13px;
    margin: 5px 0;
    padding: 2px 0;
    transition: all 0.3s ease;
    cursor: default; /* no pointer */
}

.column .dropdown-item:hover {
    color: #333;
    font-weight: normal;
    background: none;
    transform: none;
}


/* =========================
   FOOTER
========================= */
footer {
    margin-top: 50px;
    padding: 20px;
    text-align: center;
    background: #ececec;
    color: #000;
    font-size: 14px;
    letter-spacing: 2px;
    text-transform: uppercase;
}

</style>

@vite('resources/js/app.js')
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="container">

    <div class="d-flex justify-content-between align-items-center">

        <div class="logo" > <a href="{{ route('index') }}">PureAura</a></div>

        <nav class="nav">

    
    <a class="nav-link" href="{{ route('products.display') }}">Boutique</a>

    <!-- DROPDOWN -->
    <div class="dropdown">
    <span class="nav-link">Catégories ▾</span>

    <div class="dropdown-menu">

        <!-- Skincare -->
        <div class="column">
            <h4>
                <a href="{{ route('products.display', ['category' => 'skincare']) }}" style="text-decoration:none; color:inherit;">
                    Skincare
                </a>
            </h4>
            <span class="dropdown-item">Soins Visage</span>
            <span class="dropdown-item">Sun Care</span>
            <span class="dropdown-item">Organic & Natural</span>
        </div>

        <!-- Makeup -->
        <div class="column">
            <h4>
                <a href="{{ route('products.display', ['category' => 'makeup']) }}" style="text-decoration:none; color:inherit;">
                    Makeup
                </a>
            </h4>
            <span class="dropdown-item">Fond de teint</span>
            <span class="dropdown-item">Rouge à lèvres</span>
            <span class="dropdown-item">Mascara</span>
            <span class="dropdown-item">Poudre & Blush</span>
            <span class="dropdown-item">Ombres à paupières</span>
            <span class="dropdown-item">Tools & Accessories</span>
        </div>

        <!-- Fragrance -->
        <div class="column">
            <h4>
                <a href="{{ route('products.display', ['category' => 'fragrance']) }}" style="text-decoration:none; color:inherit;">
                    Fragrance
                </a>
            </h4>
            <span class="dropdown-item">Parfums Femme</span>
            <span class="dropdown-item">Parfums Homme</span>
            <span class="dropdown-item">Eaux de parfum</span>
            <span class="dropdown-item">Désodorisants</span>
        </div>

        <!-- Hair Care -->
        <div class="column">
            <h4>
                <a href="{{ route('products.display', ['category' => 'hair-care']) }}" style="text-decoration:none; color:inherit;">
                    Hair Care
                </a>
            </h4>
            <span class="dropdown-item">Shampooing</span>
            <span class="dropdown-item">Après-shampooing</span>
            <span class="dropdown-item">Masques capillaires</span>
            <span class="dropdown-item">Huiles & Sérums</span>
        </div>

        <!-- Body Care -->
        <div class="column">
            <h4>
                <a href="{{ route('products.display', ['category' => 'body-care']) }}" style="text-decoration:none; color:inherit;">
                    Body Care
                </a>
            </h4>
            <span class="dropdown-item">Crèmes corps</span>
            <span class="dropdown-item">Gommages</span>
            <span class="dropdown-item">Huiles</span>
            <span class="dropdown-item">Laits corporels</span>
        </div>

        <!-- Men’s Grooming -->
        <div class="column">
            <h4>
                <a href="{{ route('products.display', ['category' => 'mens-grooming']) }}" style="text-decoration:none; color:inherit;">
                    Men's Grooming
                </a>
            </h4>
            <span class="dropdown-item">Soins hommes</span>
            <span class="dropdown-item">Rasage & Barbe</span>
        </div>

    </div>
</div>



    <a class="nav-link" href="{{ route('contact') }}">Contact</a>
    {{-- ================= GUEST ================= --}}
@guest
    <a class="nav-link" href="{{ route('login') }}">Se connecter</a>
@endguest


{{-- ================= AUTH ================= --}}
@auth
{{-- Panier --}}
    <a class="nav-link" href="{{ route( 'cart.index') }}">Panier</a>

    {{-- Favoris --}}
    <a class="nav-link" href="{{ route( 'favorites.index') }}">Favoris</a>
<div class="dropdown account-dropdown">

    <div class="account-trigger">
<!-- <img src="{{ asset('images/users/' . Auth::user()->image) }}" alt="avatar" /> -->

        <span>{{ Auth::user()->fname }}</span>
    </div>

    <div class="account-menu">
        <div class="account-header">
            <!-- <img src="{{ Auth::user()->image }}" alt="avatar"> -->
            <p>{{ Auth::user()->fname }}</p>
        </div>

        <a href="{{ route('profile.edit') }}">Mon profil</a>
        

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    </div>

</div>
@endauth




</nav>

    
        

    </div>
</header>

<div class="container mt-4">

    <div id="app">
        @yield('content')
    </div>

    @vite('resources/js/app.js')


</div>

<!-- ================= FOOTER ================= -->
<footer>
    © {{ date('Y') }} PureAura — Tous droits réservés.<br>
    Conçu avec love par PureAura Team.
</footer>
@yield('scripts')
</body>
</html>
