<?php

declare(strict_types=1);

class ProduitController extends Controller
{
    public function index(): void
    {
        $search = trim($_GET['recherche'] ?? '');
        $categorie = trim($_GET['categorie'] ?? '');

        $produitModel = new Produit();

        $this->view('produit/index', [
            'title' => 'Catalogue',
            'produits' => $produitModel->getPublicCatalogue(
                $search,
                $categorie
            ),
            'categories' => $produitModel->getCategories(),
            'search' => $search,
            'categorieSelectionnee' => $categorie,
        ]);
    }
public function show(): void
{
    $id = filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT
    );

    if (!$id) {
        http_response_code(400);
        exit('Identifiant du produit invalide.');
    }

    $produitModel = new Produit();

    $produit = $produitModel->findPublicById((int) $id);

    if (!$produit) {
        http_response_code(404);
        exit('Produit introuvable.');
    }

    $images = $produitModel->getImages((int) $id);

    $this->view('produit/show', [
        'title' => $produit['nom'],
        'produit' => $produit,
        'images' => $images,
    ]);
}
}
