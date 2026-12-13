<?php

namespace App\Http\Controllers;

class CatalogueController extends Controller
{
    public function accueil()
    {
        $titre = 'Catalogue informatique';
        $ecole = 'HESTIM';
        $formation = '3IIR';

        return view('accueil', compact('titre', 'ecole', 'formation'));
    }

    public function produits()
    {
        $produits = [
            [
                'id' => 1,
                'nom' => 'Ordinateur portable',
                'prix' => 8500,
                'stock' => 10,
            ],
            [
                'id' => 2,
                'nom' => 'Souris sans fil',
                'prix' => 150,
                'stock' => 25,
            ],
            [
                'id' => 3,
                'nom' => 'Clavier mecanique',
                'prix' => 450,
                'stock' => 0,
            ],
            [
                'id' => 4,
                'nom' => 'Ecran 24 pouces',
                'prix' => 1800,
                'stock' => 8,
            ],
        ];

        return view('produits', compact('produits'));
    }

    public function detail($id)
    {
        $produits = [
            1 => [
                'nom' => 'Ordinateur portable',
                'prix' => 8500,
            ],
            2 => [
                'nom' => 'Souris sans fil',
                'prix' => 150,
            ],
            3 => [
                'nom' => 'Clavier mecanique',
                'prix' => 450,
            ],
        ];

        if (! isset($produits[$id])) {
            abort(404);
        }

        return view('detail', [
            'produit' => $produits[$id],
        ]);
    }
}
