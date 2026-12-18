@extends('layout')

@section('contenu')
<br>
<h1 class="text-primary h2">Hôtels BRIT HOTEL</h1>
<br>

@foreach($lesHotels as $unHotel)
    <div>
        <span class="text-primary h6 fw-bold">{{ $unHotel->nom }}</span>
        <span>{{ $unHotel->rue1 }} @if($unHotel->rue2){{ $unHotel->rue2 }} @endif {{ $unHotel->cp }} {{ $unHotel->ville }} - {{ $unHotel->telephone }}</span>
        <span class="text-muted">({{ $unHotel->chambres->count() }} chambres)</span>
    </div>

    <!-- Équipements en texte simple -->
    <div class="small text-secondary my-1">
        Équipements : 
        @forelse($unHotel->equipements as $unEquipement)
            {{ $unEquipement->libelle }}@if(!$loop->last), @endif
        @empty
            Aucun équipement
        @endforelse
    </div>

    <!-- Photos de l'hôtel -->
    <div class="mt-1">
        @foreach($unHotel->photos as $unePhoto)
            <img src="{{ asset('images/' . $unePhoto->nomfichier) }}" height="50" class="me-1 mb-1">
        @endforeach
    </div>

    <br>
@endforeach

@endsection
