@extends('layout')

@section('contenu')
<br>
<h1 class="text-primary h2">Effectuer une réservation</h1>
<br>

<form method="get" action="{{ route('reservation') }}">
    Sélectionner un hôtel :
    <select name="cbohotel" required>
        <option value="">-- Choisir un hôtel --</option>
        @foreach($lesHotels as $h)
            <option value="{{ $h->id }}" {{ (isset($idHotel) && $idHotel == $h->id) ? 'selected' : '' }}>
                {{ $h->nom }}
            </option>
        @endforeach
    </select>
    <br><br>
    Date d'arrivée : <input type="date" name="datedebut" value="{{ $dateDebut ?? '' }}" required>
    &nbsp;&nbsp;
    Date de départ : <input type="date" name="datefin" value="{{ $dateFin ?? '' }}" required>
    <br><br>
    <input type="submit" value="Rechercher les chambres" class="btn btn-primary btn-sm">
</form>

<br>

@if(isset($chambresDispo))
    <h4 class="text-primary">Chambres disponibles</h4>

    @if($chambresDispo->count() > 0)
        <form method="post" action="{{ route('reservation.creer') }}">
            @csrf
            <input type="hidden" name="hotel_id" value="{{ $idHotel }}">
            <input type="hidden" name="datedebut" value="{{ $dateDebut }}">
            <input type="hidden" name="datefin" value="{{ $dateFin }}">

            <p>Choisir une ou plusieurs chambres :</p>
            @foreach($chambresDispo as $c)
                <input type="checkbox" name="chambres[]" value="{{ $c->id }}"> Chambre n° {{ $c->numero }} <br>
            @endforeach
            <br>
            <input type="submit" value="Valider la réservation" class="btn btn-success">
        </form>
    @else
        <p class="text-danger">Aucune chambre disponible pour cette période.</p>
    @endif
@endif

@endsection
