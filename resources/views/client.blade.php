@extends('layout')

@section('contenu')
<br>
<h1 class="text-primary h2">Créer compte client</h1>

<div class="card" style="width: 600px;">
    <div class="card-body">
        <form action="{{ route('client') }}" method="POST">
            @csrf
            <table class="table table-borderless">
                <tr>
                    <td width="35%">Compte (adresse mail)</td>
                    <td><input type="email" id="mail" name="mail" required maxlength="50" class="form-control"></td>
                </tr>
                <tr>
                    <td>Mot de passe</td>
                    <td><input type="password" id="motpasse" name="motpasse" required minlength="4" maxlength="30" class="form-control"></td>
                </tr>
                <tr>
                    <td>Nom</td>
                    <td><input type="text" id="nom" name="nom" required maxlength="30" class="form-control"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><button type="submit" class="btn btn-primary">Créer compte</button></td>
                </tr>
            </table>
        </form>
    </div>
</div>
@endsection
