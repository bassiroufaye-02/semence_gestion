<h1>Modifier la semence</h1>
<form action="{{ route('semences.update', $semence->id) }}" method="POST">
 @csrf
 @method('PUT')
 <label for="nom">Nom</label>
 <input type="text" name="nom" id="nom" value="{{ $semence->nom }}">
 <label for="type">Type</label>
 <input type="text" name="type" id="type" value="{{ $semence->type }}">
 <label for="description">Description</label>
 <textarea name="description" id="description">{{ $semence->description
}}</textarea>
 <label for="quantite">Quantité</label>
 <input type="number" name="quantite" id="quantite" value="{{ $semence->quantite
}}">
 <label for="date_achat">Date d'achat</label>
 <input type="date" name="date_achat" id="date_achat" value="{{ $semence->date_achat }}">
 <button type="submit">Modifier</button>
</form>
