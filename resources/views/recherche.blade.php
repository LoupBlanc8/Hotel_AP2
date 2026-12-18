@extends('layout')

@section('contenu')
<br>
<h1 class="text-primary h2">Recherche d'un hôtel</h1>

<form method="GET" action="{{ route('rechercher') }}">
    Sélectionner un hôtel :
    <select name="cbohotel" id="cbohotel">
        <option value="">-- Choisir un hôtel --</option>
        @foreach($lesHotels as $h)
            <option value="{{ $h->id }}" {{ (isset($unHotel) && $unHotel->id == $h->id) ? 'selected' : '' }}>
                {{ $h->nom }}
            </option>
        @endforeach
    </select>
    <input type="submit" name="btnafficherhotel" value="Afficher" class="btn btn-primary btn-sm">
</form>

<br>

@if($unHotel)
    <h4 class="text-primary">Hôtel {{ $unHotel->nom }}</h4>
    <p>
        {{ $unHotel->rue1 }} @if($unHotel->rue2){{ $unHotel->rue2 }} @endif {{ $unHotel->cp }} {{ $unHotel->ville }}<br>
        {{ $unHotel->telephone }}<br>
        Prix : <strong>{{ $unHotel->prix }} €</strong><br>
        <em>{{ $unHotel->descourt }}</em><br>
        {{ $unHotel->deslong }}
    </p>

    <h4 class="text-primary">Equipements</h4>
    <p>
        @forelse($unHotel->equipements as $unEquipement)
            {{ $unEquipement->libelle }}@if(!$loop->last) - @endif
        @empty
            <span>Aucun équipement</span>
        @endforelse
    </p>

    <h4 class="text-primary">Photos</h4>
    <p>
        @forelse($unHotel->photos as $unePhoto)
            <img src="{{ asset('images/' . $unePhoto->nomfichier) }}" width="280" class="me-2 mb-2">
        @empty
            <span>Aucune photo</span>
        @endforelse
    </p>
@endif

@endsection
