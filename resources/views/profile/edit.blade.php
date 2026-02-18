@extends('layouts.fronts')

@section('title','Mon Profil')

@section('content')
<div class="container py-5 d-flex justify-content-center">
    <div class="profile-modal shadow-lg rounded-4 d-flex flex-column flex-md-row" style="background:#fff; width:900px; max-width:100%;">

        {{-- Menu gauche / sidebar --}}
        <div class="profile-menu p-4 d-flex flex-row flex-md-column align-items-center flex-shrink-0" style="background:#f5f5f5; border-bottom:1px solid #dcdcdc; border-right:1px solid #dcdcdc; min-width:220px;">
            @php
                $profileImage = $user->image ? asset('uploads/users/'.$user->image) : asset('uploads/users/default.png');
            @endphp
            <div class="profile-pic-wrapper position-relative mb-4 d-flex justify-content-center">
                <img src="{{ $profileImage }}" class="rounded-circle" style="width:120px; height:120px; object-fit:cover;" alt="Profil">
                <label for="imageUpload" class="camera-overlay">
                    <i class="fas fa-camera"></i>
                </label>
                <input type="file" name="image" id="imageUpload" form="profileForm" class="d-none">
            </div>

            <ul class="list-unstyled w-100">
                <li class="mb-2">
                    <a href="#personalInfo" class="menu-link active">Infos Personnelles</a>
                </li>
                <li class="mb-2">
                    <a href="#passwordSection" class="menu-link">Mot de passe</a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('favorites.index') }}" class="menu-link">Mes Favoris</a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('cart.index') }}" class="menu-link">Mon Panier</a>
                </li>
                <li class="mt-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-gold w-100">Déconnexion</button>
                    </form>
                </li>
            </ul>
        </div>

        {{-- Formulaire droite --}}
        <div class="profile-form p-4 flex-grow-1">

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                @csrf

                <div id="personalInfo">
                    <h4 class="mb-4 fw-bold" style="color:#111;">Infos Personnelles</h4>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prénom</label>
                            <input type="text" name="fname" class="form-control" value="{{ old('fname', $user->fname) }}">
                            @error('fname') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom</label>
                            <input type="text" name="lname" class="form-control" value="{{ old('lname', $user->lname) }}">
                            @error('lname') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
                        @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div id="passwordSection" class="mt-4">
                    <h4 class="mb-4 fw-bold" style="color:#111;">Mot de passe</h4>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control">
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirmer mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-gold w-100 fw-bold mt-3">Mettre à jour</button>
            </form>
        </div>

    </div>
</div>
{{-- ALERT DYNAMIQUE --}}
@if(session('success'))
    <div id="successAlert" class="alert-success-box">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif
{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">

<style>
/* Palette: blanc / noir / gris clair / touche dorée */
.profile-modal { overflow: hidden; border-radius: 12px; }
.profile-menu .profile-pic-wrapper { position: relative; }
.profile-menu .camera-overlay {
    position: absolute; bottom:0; left:50%; transform:translateX(-50%);
    background: rgba(201,164,76,0.8); color:#fff;
    padding:6px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center;
}
.profile-menu .camera-overlay i { font-size:14px; }
.profile-menu ul li a.menu-link { color:#111; text-decoration:none; display:flex; align-items:center; padding:6px 10px; border-radius:6px; }
.profile-menu ul li a.menu-link.active, .profile-menu ul li a.menu-link:hover { background:#dcdcdc; color:#c9a44c; }
.form-control { border-radius:6px; border:1px solid #dcdcdc; }
.form-control:focus { box-shadow:none; border-color:#111; }
.btn-gold { background:#c9a44c; color:#111; border:none; }
.btn-gold:hover { background:#b79438; color:#fff; }

/* ALERT SUCCESS DYNAMIQUE */
#successAlert {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #eaf8e6;
    color: #2d662d;
    border: 1px solid #2d662d;
    padding: 12px 15px;
    border-radius: 8px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 9999;
    animation: slideIn 0.5s ease;
}

/* Animation disparition */
@keyframes slideIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width:767px){
    .profile-modal { flex-direction:column; }
    .profile-menu { flex-direction:row; border-bottom:1px solid #dcdcdc; border-right:none; padding:1rem; justify-content-around; }
    .profile-menu ul { flex-direction:row; width:auto; }
    .profile-menu ul li { margin:0 5px; }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const alertBox = document.getElementById('successAlert');
    if(alertBox){
        setTimeout(() => {
            alertBox.style.transition = 'all 0.5s ease';
            alertBox.style.opacity = '0';
            alertBox.style.transform = 'translateY(-20px)';
            setTimeout(() => alertBox.remove(), 500);
        }, 3000); 
    }
});
</script>
@endsection
