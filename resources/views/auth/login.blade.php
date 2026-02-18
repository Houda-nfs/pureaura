@extends('layouts.fronts')

@section('content')

<style>
/* ================= CONTAINER ================= */
.auth-container {
    display: flex;
    min-height: calc(100vh - 180px);
}

/* ================= IMAGE SIDE ================= */
.image-side {
    width: 45%;
    background-image: url('https://i.pinimg.com/1200x/6f/d9/68/6fd9681e902540d007316186864e5277.jpg');
    background-size: cover;
    background-position: center;
}

/* ================= FORM SIDE ================= */
.auth-box {
    width: 55%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #ececec;
    overflow: hidden;
}

/* ================= FORM WRAPPER ================= */
.auth-form {
    width: 100%;
    max-width: 420px;
    animation: slideForm 1.4s ease forwards;
}

/* ================= TITLE ================= */
.auth-form h2 {
    font-size: 46px;
    text-align: center;
    margin-bottom: 50px;
    letter-spacing: 6px;
    color: rgba(0, 0, 0, 0.85);
}

/* ================= INPUT GROUP ================= */
.form-group {
    margin-bottom: 28px;
    opacity: 0;
    transform: translateY(25px);
    animation: fieldFade 1s ease forwards;
}

.form-group:nth-child(1) { animation-delay: .4s; }
.form-group:nth-child(2) { animation-delay: .6s; }

/* ================= INPUT ================= */
.auth-form input {
    width: 100%;
    padding: 14px 0;
    border: none;
    border-bottom: 1px solid #aaa;
    background: transparent;
    font-size: 15px;
    letter-spacing: 1px;
    outline: none;
    transition: .4s;
}

.auth-form input::placeholder {
    color: #777;
}

.auth-form input:focus {
    border-color: rgba(173, 52, 100, 0.8);
}

/* ================= BUTTON ================= */
.auth-form button {
    width: 100%;
    margin-top: 40px;
    padding: 14px;
    background: rgba(0, 0, 0, 0.85);
    color: #fff;
    border: none;
    font-size: 14px;
    letter-spacing: 3px;
    text-transform: uppercase;
    cursor: pointer;
    transition: .4s;
    opacity: 0;
    animation: fieldFade 1s ease forwards;
    animation-delay: .9s;
}

.auth-form button:hover {
    background: rgba(0, 0, 0, 1);
}

/* ================= LINKS ================= */
.auth-form p {
    text-align: center;
    margin-top: 35px;
    font-size: 13px;
    letter-spacing: 1px;
}

.auth-form p a {
    color: rgba(6, 2, 4, 0.85);
    text-decoration: none;
    font-weight: 500;
}

/* ================= ANIMATIONS ================= */
@keyframes slideForm {
    from {
        opacity: 0;
        transform: translateX(80px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fieldFade {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ================= RESPONSIVE ================= */
@media(max-width: 992px) {
    .auth-container {
        flex-direction: column;
    }

    .image-side {
        height: 45vh;
        width: 100%;
    }

    .auth-box {
        width: 100%;
        padding: 60px 30px;
    }
}
</style>

<div class="auth-container">

    <!-- IMAGE -->
    <div class="image-side"></div>

    <!-- FORM -->
    <div class="auth-box">
        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf

            <h2>PURE AURA</h2>

            <div class="form-group">
                <input type="email" name="email" placeholder="EMAIL" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="PASSWORD" required>
            </div>

            <button type="submit">SIGN IN</button>

            <p>
                No account yet?
                <a href="{{ route('register') }}">Create one</a>
            </p>
        </form>
    </div>

</div>

@endsection
