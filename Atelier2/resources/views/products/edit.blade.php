@extends("layout/app")
@section("content")
    <br>
    <br>
    <form action="{{ route("products.update", $product) }}" method="POST">
        @method("PUT")
        @csrf
        <fieldset>
            <legend>Ajouter un produit</legend>
            <div>
                <label for="name">Nom</label>
                <input type="text" id="name" name="name" value="{{ $product['name'] }}"
                    placeholder="Saissir le nom du produit">

            </div>
            <br>
            <div>
                <label for="price">Prix</label>
                <input type="number" id="price" name="price" value="{{ $product['price'] }}"
                    placeholder="Saissir le prix du produit">
            </div>
            <br>
            <div>
                <label for="quantity">Quantité</label>
                <input type="number" id="quantity" name="quantity" value="{{ $product['quantity'] }}"
                    placeholder="Saissir la quantité du produit">
            </div>
            <br>
            <button type="submit">Modifier</button>
            <button type="reset">Vider Formulaire</button>
        </fieldset>
    </form>
@endsection