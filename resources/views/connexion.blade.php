@extends('layout')

@section('contenu')
<br>
<h1 class="text-primary h2">Se connecter</h1>

@if(isset($erreur))
    <div class="alert alert-danger" style="width: 400px;">
        {{ $erreur }}
    </div>
@endif

<div class="card" style="width: 400px;">
    <div class="card-body">
        <form action="{{ route('connexion') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="mail">Compte (adresse mail)</label>
                <input type="email" class="form-control" id="mail" name="mail" required maxlength="50">
            </div>

            <div class="mb-3">
                <label for="motpasse">Mot de passe</label>
                <input type="password" class="form-control" id="motpasse" name="motpasse" required maxlength="30">
            </div>

            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
    </div>
</div>
@endsection
