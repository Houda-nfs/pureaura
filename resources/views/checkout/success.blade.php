@extends('layouts.fronts')

@section('title','Success')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
.success-box{
    max-width:600px;
    margin:100px auto;
    text-align:center;
    padding:40px;
    background:white;
    border-radius:16px;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
    animation:pop .7s ease;
}
.success-box i{
    font-size:70px;
    color:green;
}
.success-box h2{
    margin:20px 0;
}
.success-box a{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:black;
    color:white;
    border-radius:10px;
    text-decoration:none;
}
@keyframes pop{
    from{transform:scale(.5); opacity:0;}
    to{transform:scale(1); opacity:1;}
}
</style>

<div class="success-box">
    <i class="fa fa-check-circle"></i>
    <h2>Merci pour votre commande !</h2>
    <p>Votre commande a été passée avec succès.</p>
    <a href="{{ route('products.display') }}">Retour à la boutique</a>
</div>

@endsection
