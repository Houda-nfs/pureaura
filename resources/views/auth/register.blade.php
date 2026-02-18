@extends('layouts.fronts')

@section('content')

<style>
/* ===============================
   CONTAINER GLOBAL
================================ */
.auth-container {
    display:flex;
    min-height: calc(100vh - 200px);
}

/* ===============================
   IMAGE GAUCHE
================================ */
.image-side {
    width:50%;
    height:100vh;
    background-image:url('https://i.pinimg.com/736x/0d/52/89/0d528996a07e70667119efb3ae8b3675.jpg');
    background-size:cover;
    background-position:center;
    position:relative;
    display:flex;
    align-items:flex-end;
    padding:80px;
}

/* TEXTE EDITORIAL */
.image-side .editorial {
    color:#fff;
    max-width:420px;
    animation: fadeSlideLeft 1.4s ease forwards;
}

.image-side h3 {
    font-size:34px;
    letter-spacing:3px;
    margin-bottom:15px;
}

.image-side p {
    font-size:15px;
    line-height:1.7;
    opacity:0.85;
}

/* ===============================
   FORMULAIRE
================================ */
.auth-box {
    width:50%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:0 90px;
    background:#ececec;
}

.auth-box h2 {
    font-size:32px;
    letter-spacing:4px;
    margin-bottom:40px;
    text-align:center;
    color:#111;
}

/* GRID INPUTS */
.form-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.form-group {
    position:relative;
    opacity:0;
    transform:translateY(25px);
    animation: fadeSlideUp 0.8s forwards;
}

.form-group:nth-child(1){animation-delay:.1s}
.form-group:nth-child(2){animation-delay:.2s}
.form-group:nth-child(3){animation-delay:.3s}
.form-group:nth-child(4){animation-delay:.4s}
.form-group:nth-child(5){animation-delay:.5s}
.form-group:nth-child(6){animation-delay:.6s}
.form-group:nth-child(7){animation-delay:.7s}

.auth-box input {
    width:100%;
    padding:14px 0;
    border:none;
    border-bottom:1px solid #aaa;
    background:transparent;
    outline:none;
    font-size:15px;
    color:#111;
}

.auth-box input::placeholder {
    color:#999;
    letter-spacing:1px;
}

/* INPUT FULL */
.full {
    grid-column:1 / -1;
}

/* ===============================
   BUTTON
================================ */
.auth-box button {
    margin-top:40px;
    width:100%;
    padding:16px;
    background:#111;
    color:#ececec;
    font-size:14px;
    letter-spacing:3px;
    border:none;
    cursor:pointer;
    transition:.4s ease;
}

.auth-box button:hover {
    background:#000;
    letter-spacing:5px;
}

/* ===============================
   LINK
================================ */
.auth-box p {
    text-align:center;
    margin-top:30px;
    font-size:14px;
}

.auth-box p a {
    color:#111;
    text-decoration:underline;
}

/* ===============================
   ANIMATIONS
================================ */
@keyframes fadeSlideUp {
    to { opacity:1; transform:translateY(0); }
}

@keyframes fadeSlideLeft {
    from { opacity:0; transform:translateX(-40px); }
    to { opacity:1; transform:translateX(0); }
}

/* ===============================
   RESPONSIVE
================================ */
@media(max-width:1024px){
    .auth-container { flex-direction:column; }
    .image-side, .auth-box { width:100%; height:auto; }
    .auth-box { padding:60px; }
    .image-side { padding:50px; }
}
</style>

<div class="auth-container">

    <!-- IMAGE + TEXTE -->
    <div class="image-side">
        <div class="editorial">
            <h3>PURE AURA</h3>
            <p>
                Rejoignez l’univers PURE AURA.<br>
                Beauté raffinée, soins premium et élégance intemporelle,
            </p>
        </div>
    </div>

    <!-- FORMULAIRE -->
    <div class="auth-box">
        <h2>CREATE ACCOUNT</h2>

        {{-- Success message --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0; padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <input type="text" name="first_name" placeholder="First Name" required>
                </div>

                <div class="form-group">
                    <input type="text" name="last_name" placeholder="Last Name" required>
                </div>

                <div class="form-group full">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <input type="text" name="phone" placeholder="Phone" required>
                </div>

                <div class="form-group">
                    <input type="text" name="address" placeholder="Address" required>
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="form-group">
                    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                </div>
            </div>

            <button type="submit">REGISTER</button>
        </form>

        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>

</div>

@endsection
