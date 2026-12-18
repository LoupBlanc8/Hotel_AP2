@extends('layout')

@section('contenu')
<br>
<h1 class="text-primary h2">Mes réservations</h1>
<br>

@if($lesReservations->count() > 0)
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Hôtel</th>
                <th>Date d'arrivée</th>
                <th>Date de départ</th>
                <th>Chambres</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lesReservations as $uneRes)
                <tr>
                    <td>{{ $uneRes->hotel->nom }} ({{ $uneRes->hotel->ville }})</td>
                    <td>{{ date('d/m/Y', strtotime($uneRes->datedebut)) }}</td>
                    <td>{{ date('d/m/Y', strtotime($uneRes->datefin)) }}</td>
                    <td>
                        @foreach($uneRes->chambres as $uneChambre)
                            Chambre n° {{ $uneChambre->numero }}@if(!$loop->last), @endif
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>Vous n'avez aucune réservation pour le moment.</p>
@endif

@endsection
