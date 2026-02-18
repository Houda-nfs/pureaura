@extends('layouts.fronts')

@section('content')
<div class="container mt-5">

    <h1 class="mb-4 text-center" style="letter-spacing:1px; color:#333;">Historique de vos commandes</h1>

    @if($orderHistories->isEmpty())
        <!-- Message quand l'historique est vide -->
        <div class="text-center py-5" style="background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.05); animation:fadeIn 0.8s;">
            <i class="fas fa-box-open fa-4x mb-3" style="color:#6c757d;"></i>
            <h3 class="mb-2">Aucune commande pour le moment</h3>
            <p class="text-muted">Vous n'avez encore passé aucune commande. Découvrez nos produits et faites votre premier achat !</p>
            <a href="{{ route('products.display') }}" class="btn btn-primary mt-3 shadow-sm">Voir la boutique</a>
        </div>
    @else
        <!-- Tableau des commandes -->
        <div class="table-responsive" style="animation:fadeInUp 0.8s;">
            <table class="table table-striped table-borderless align-middle text-center shadow-sm">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Paiement</th>
                        <th>Nom</th>
                        <th>Adresse</th>
                        <th>Ville</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orderHistories as $history)
                        <tr>
                            <td>{{ $history->created_at->format('d/m/Y') }}</td>
                            <td>{{ number_format($history->total, 2) }} MAD</td>
                            <td>
                                <span class="badge 
                                    @if($history->status === 'pending') bg-warning
                                    @elseif($history->status === 'completed') bg-success
                                    @elseif($history->status === 'cancelled') bg-danger
                                    @else bg-secondary @endif">
                                    {{ ucfirst($history->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($history->payment_status === 'pending') bg-warning
                                    @elseif($history->payment_status === 'paid') bg-success
                                    @else bg-secondary @endif">
                                    {{ ucfirst($history->payment_status) }}
                                </span>
                            </td>
                            <td>{{ $history->name }}</td>
                            <td>{{ $history->address }}</td>
                            <td>{{ $history->city }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>

<style>
    /* Animations */
    @keyframes fadeIn {
        0% {opacity:0; transform:translateY(20px);}
        100% {opacity:1; transform:translateY(0);}
    }

    @keyframes fadeInUp {
        0% {opacity:0; transform:translateY(40px);}
        100% {opacity:1; transform:translateY(0);}
    }

    /* Animation appliquée */
    .table-responsive, .text-center.py-5 {
        animation: fadeInUp 0.8s ease forwards;
    }

    /* Table style sobre */
    table.table {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    table th, table td {
        vertical-align: middle !important;
        font-size: 14px;
        padding: 12px 8px;
        color: #495057;
    }

    table th {
        font-weight: 600;
        letter-spacing: 0.5px;
        color: #343a40;
    }

    /* Badge style doux */
    .badge {
        font-size: 0.85em;
        padding: 6px 10px;
        border-radius: 12px;
        text-transform: capitalize;
    }

    .bg-warning {
        background-color: #ffc107 !important;
        color: #212529 !important;
    }
    .bg-success {
        background-color: #198754 !important;
        color: #fff !important;
    }
    .bg-danger {
        background-color: #dc3545 !important;
        color: #fff !important;
    }
    .bg-secondary {
        background-color: #6c757d !important;
        color: #fff !important;
    }

    /* Bouton boutique sobre */
    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
        transition: all 0.3s;
    }
    .btn-primary:hover {
        background-color: #0b5ed7;
        border-color: #0b5ed7;
        color: #fff;
    }

    /* Responsive table */
    @media(max-width:768px) {
        table th, table td {
            font-size: 12px;
            padding: 8px 6px;
        }
    }
</style>
@endsection
