<?php

declare(strict_types=1);

class ProxyController extends Controller
{
    public function index(): void
    {
        $this->requireRole('PROXY');

        $produitModel = new Produit();

        $produits = $produitModel->getByProxy(
            (int) $_SESSION['user']['id']
        );

        $this->view('proxy/index', [
            'title' => 'Mes produits',
            'produits' => $produits,
        ]);
    }

    public function create(): void
    {
        $this->requireRole('PROXY');

        $categorieModel = new Categorie();
        $marqueModel = new Marque();

        $this->view('proxy/create', [
            'title' => 'Ajouter un produit',
            'categories' => $categorieModel->getActive(),
            'marques' => $marqueModel->getActive(),
            'errors' => [],
        ]);
    }
public function store(): void
{
    $this->requireRole('PROXY');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect(
            '/Bridge/public/index.php?controller=proxy&action=create'
        );
    }

    $data = [
        'nom' => trim($_POST['nom'] ?? ''),
        'id_categorie' => (int) ($_POST['id_categorie'] ?? 0),
        'id_marque' => (int) ($_POST['id_marque'] ?? 0),
        'description' => trim($_POST['description'] ?? ''),
        'prix_base_usd' => (float) ($_POST['prix_base_usd'] ?? 0),
        'stock' => (int) ($_POST['stock'] ?? 0),
        'disponibilite' => isset($_POST['disponibilite']) ? 1 : 0,
        'id_proxy' => (int) $_SESSION['user']['id'],
        'image' => null,
    ];

    $errors = $this->validateProduct($data);

    $imagesValides = [];

    if (!$errors && isset($_FILES['images'])) {
        try {
            $imagesValides = $this->uploadMultipleImages(
                $_FILES['images']
            );
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if ($errors) {
        $categorieModel = new Categorie();
        $marqueModel = new Marque();

        $this->view('proxy/create', [
            'title' => 'Ajouter un produit',
            'categories' => $categorieModel->getActive(),
            'marques' => $marqueModel->getActive(),
            'errors' => $errors,
        ]);

        return;
    }

    /* Après mise à jour de la function pour pouvoir televerser plusieurs images   on conserve la première image dans produit.image
     pour ne pas casser le catalogue actuel */

    if (!empty($imagesValides)) {
        $data['image'] = $imagesValides[0];
    }

    $produitModel = new Produit();

    $idProduit = $produitModel->create($data);

    if (!$idProduit) {
        foreach ($imagesValides as $nomFichier) {
            $chemin = dirname(__DIR__, 2)
                . '/public/uploads/'
                . $nomFichier;

            if (is_file($chemin)) {
                unlink($chemin);
            }
        }

        throw new RuntimeException(
            'Impossible de créer le produit.'
        );
    }

    foreach ($imagesValides as $index => $nomFichier) {
        $produitModel->addImage(
            (int) $idProduit,
            $nomFichier,
            $index === 0,
            $index
        );
    }

    $_SESSION['success'] = 'Le produit a été ajouté avec succès.';

    $this->redirect(
        '/Bridge/public/index.php?controller=proxy&action=index'
    );
}
    public function edit(): void
{
    $this->requireRole('PROXY');

    $idProduit = filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT
    );

    if (!$idProduit) {
        http_response_code(400);
        exit('Produit invalide.');
    }

    $produitModel = new Produit();

    $produit = $produitModel->findByProxy(
        (int) $idProduit,
        (int) $_SESSION['user']['id']
    );

    if (!$produit) {
        http_response_code(404);
        exit('Produit introuvable ou accès interdit.');
    }

    $categorieModel = new Categorie();
    $marqueModel = new Marque();

   $this->view('proxy/edit', [
    'title' => 'Modifier le produit',
    'produit' => $produit,
    'images' => $produitModel->getImages((int) $idProduit),
    'categories' => $categorieModel->getActive(),
    'marques' => $marqueModel->getActive(),
    'errors' => [],
   ]);
  }

public function update(): void
{
    $this->requireRole('PROXY');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect(
            '/Bridge/public/index.php?controller=proxy&action=index'
        );
    }

    $idProduit = filter_input(
        INPUT_POST,
        'id_produit',
        FILTER_VALIDATE_INT
    );

    if (!$idProduit) {
        http_response_code(400);
        exit('Produit invalide.');
    }

    $produitModel = new Produit();

    $produit = $produitModel->findByProxy(
        (int) $idProduit,
        (int) $_SESSION['user']['id']
    );

    if (!$produit) {
        http_response_code(404);
        exit('Produit introuvable ou accès interdit.');
    }

    $data = [
        'nom' => trim($_POST['nom'] ?? ''),
        'id_categorie' => (int) ($_POST['id_categorie'] ?? 0),
        'id_marque' => (int) ($_POST['id_marque'] ?? 0),
        'description' => trim($_POST['description'] ?? ''),
        'prix_base_usd' => (float) ($_POST['prix_base_usd'] ?? 0),
        'stock' => (int) ($_POST['stock'] ?? 0),
        'disponibilite' => isset($_POST['disponibilite']) ? 1 : 0,
        'image' => $produit['image'],
    ];

    $errors = $this->validateProduct($data);

    if (
        !$errors
        && isset($_FILES['image'])
        && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE)
            !== UPLOAD_ERR_NO_FILE
    ) {
        try {
            $nouvelleImage = $this->uploadImage($_FILES['image']);

            if (
                !empty($produit['image'])
                && $nouvelleImage !== null
            ) {
                $ancienneImage = __DIR__
                    . '/../../public/uploads/'
                    . $produit['image'];

                if (is_file($ancienneImage)) {
                    unlink($ancienneImage);
                }
            }

            $data['image'] = $nouvelleImage;
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if ($errors) {
        $categorieModel = new Categorie();
        $marqueModel = new Marque();

        $produit = array_merge($produit, $data);

        $this->view('proxy/edit', [
    'title' => 'Modifier le produit',
    'produit' => $produit,
    'images' => $produitModel->getImages((int)$idProduit),
    'categories' => $categorieModel->getActive(),
    'marques' => $marqueModel->getActive(),
    'errors' => $errors,
    ]);
    }

    $produitModel->updateByProxy(
        (int) $idProduit,
        (int) $_SESSION['user']['id'],
        $data
    );

    $_SESSION['success'] = 'Le produit a été modifié.';

    $this->redirect(
        '/Bridge/public/index.php?controller=proxy&action=index'
    );
}

public function toggle(): void
{
    $this->requireRole('PROXY');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Méthode non autorisée.');
    }

    $idProduit = filter_input(
        INPUT_POST,
        'id_produit',
        FILTER_VALIDATE_INT
    );

    if ($idProduit) {
        $produitModel = new Produit();

        $produitModel->toggleAvailability(
            (int) $idProduit,
            (int) $_SESSION['user']['id']
        );

        $_SESSION['success'] =
            'La disponibilité du produit a été modifiée.';
    }

    $this->redirect(
        '/Bridge/public/index.php?controller=proxy&action=index'
    );
}

public function delete(): void
{
    $this->requireRole('PROXY');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Méthode non autorisée.');
    }

    $idProduit = filter_input(
        INPUT_POST,
        'id_produit',
        FILTER_VALIDATE_INT
    );

    if (!$idProduit) {
        http_response_code(400);
        exit('Produit invalide.');
    }

    $produitModel = new Produit();

    $produit = $produitModel->findByProxy(
        (int) $idProduit,
        (int) $_SESSION['user']['id']
    );

    if (!$produit) {
        http_response_code(404);
        exit('Produit introuvable ou accès interdit.');
    }

    try {
        $produitModel->deleteByProxy(
            (int) $idProduit,
            (int) $_SESSION['user']['id']
        );

        if (!empty($produit['image'])) {
            $imagePath = __DIR__
                . '/../../public/uploads/'
                . $produit['image'];

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        $_SESSION['success'] = 'Le produit a été supprimé.';
    } catch (PDOException $exception) {
        $_SESSION['error'] =
            'Ce produit est déjà utilisé dans un panier, un devis ou une commande. '
            . 'Rendez-le indisponible au lieu de le supprimer.';
    }

    $this->redirect(
        '/Bridge/public/index.php?controller=proxy&action=index'
    );
}

public function deleteImage(): void
{
    $this->requireRole('PROXY');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Méthode non autorisée.');
    }

    $idImage = filter_input(
        INPUT_POST,
        'id_image',
        FILTER_VALIDATE_INT
    );

    if (!$idImage) {
        http_response_code(400);
        exit('Image invalide.');
    }

    $produitModel = new Produit();
    $image = $produitModel->findImage((int) $idImage);

    if (!$image) {
        http_response_code(404);
        exit('Image introuvable.');
    }

    $produit = $produitModel->findByProxy(
        (int) $image['id_produit'],
        (int) $_SESSION['user']['id']
    );

    if (!$produit) {
        http_response_code(403);
        exit('Accès interdit.');
    }

    $imagesProduit = $produitModel->getImages(
        (int) $image['id_produit']
    );

    if (count($imagesProduit) <= 1) {
        $_SESSION['error'] =
            'Le produit doit conserver au moins une image.';

        $this->redirect(
            '/Bridge/public/index.php?controller=proxy'
            . '&action=edit&id='
            . (int) $image['id_produit']
        );
    }

    $etaitPrincipale = (int) $image['image_principale'] === 1;

    if ($produitModel->deleteImage((int) $idImage)) {
        $chemin = dirname(__DIR__, 2)
            . '/public/uploads/'
            . $image['nom_fichier'];

        if (is_file($chemin)) {
            unlink($chemin);
        }

        if ($etaitPrincipale) {
            $imagesRestantes = $produitModel->getImages(
                (int) $image['id_produit']
            );

            if (!empty($imagesRestantes)) {
                $nouvellePrincipale = $imagesRestantes[0];

                $produitModel->setMainImage(
                    (int) $image['id_produit'],
                    (int) $nouvellePrincipale['id_image']
                );

                $produitModel->updateMainImage(
                    (int) $image['id_produit'],
                    $nouvellePrincipale['nom_fichier']
                );
            }
        }

        $_SESSION['success'] = 'L’image a été supprimée.';
    }

    $this->redirect(
        '/Bridge/public/index.php?controller=proxy'
        . '&action=edit&id='
        . (int) $image['id_produit']
    );
}

    private function validateProduct(array $data): array
    {
        $errors = [];

        if ($data['nom'] === '') {
            $errors[] = 'Le nom du produit est obligatoire.';
        }

        if ($data['id_categorie'] <= 0) {
            $errors[] = 'Veuillez sélectionner une catégorie.';
        }

        if ($data['id_marque'] <= 0) {
            $errors[] = 'Veuillez sélectionner une marque.';
        }

        if ($data['prix_base_usd'] <= 0) {
            $errors[] = 'Le prix doit être supérieur à zéro.';
        }

        if ($data['stock'] < 0) {
            $errors[] = 'Le stock ne peut pas être négatif.';
        }

        return $errors;
    }

    private function uploadImage(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                'Une erreur est survenue pendant l’envoi de l’image.'
            );
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException(
                'L’image ne doit pas dépasser 2 Mo.'
            );
        }

        $mimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!isset($mimeTypes[$mimeType])) {
            throw new RuntimeException(
                'Formats autorisés : JPG, PNG et WEBP.'
            );
        }

        $uploadDirectory = __DIR__ . '/../../public/uploads/';

        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0775, true);
        }

        $filename = bin2hex(random_bytes(16))
            . '.'
            . $mimeTypes[$mimeType];

        $destination = $uploadDirectory . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException(
                'Impossible d’enregistrer l’image.'
            );
        }

        return $filename;
    }

    /* nouvelle methode pour ajouter plusieurs image */

    private function uploadMultipleImages(array $files): array
{
    if (
        !isset(
            $files['name'],
            $files['tmp_name'],
            $files['error'],
            $files['size']
        )
        || !is_array($files['name'])
    ) {
        return [];
    }

    $nomsFichiers = array_filter(
        $files['name'],
        static fn ($nom) => trim((string) $nom) !== ''
    );

    if (count($nomsFichiers) > 5) {
        throw new RuntimeException(
            'Vous pouvez ajouter au maximum 5 images.'
        );
    }

    $imagesEnregistrees = [];

    foreach ($files['name'] as $index => $nomOriginal) {
        $erreur = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;

        if ($erreur === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $fichier = [
            'name' => $nomOriginal,
            'type' => $files['type'][$index] ?? '',
            'tmp_name' => $files['tmp_name'][$index] ?? '',
            'error' => $erreur,
            'size' => $files['size'][$index] ?? 0,
        ];

        try {
              $nomFichier = $this->uploadImage($fichier);

              if   ($nomFichier !== null) {
               $imagesEnregistrees[] = $nomFichier;
             }
        }   
        catch (RuntimeException $exception) {
                foreach ($imagesEnregistrees as $nomFichier) {
                $chemin = dirname(__DIR__, 2)
                    . '/public/uploads/'
                    . $nomFichier;

                if (is_file($chemin)) {
                    unlink($chemin);
                }
            }

            throw $exception;
        }
    }

    return $imagesEnregistrees;
}

public function setMainImage(): void
{
    $this->requireRole('PROXY');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Méthode non autorisée.');
    }

    $idImage = filter_input(
        INPUT_POST,
        'id_image',
        FILTER_VALIDATE_INT
    );

    if (!$idImage) {
        http_response_code(400);
        exit('Image invalide.');
    }

    $produitModel = new Produit();
    $image = $produitModel->findImage((int) $idImage);

    if (!$image) {
        http_response_code(404);
        exit('Image introuvable.');
    }

    $produit = $produitModel->findByProxy(
        (int) $image['id_produit'],
        (int) $_SESSION['user']['id']
    );

    if (!$produit) {
        http_response_code(403);
        exit('Accès interdit.');
    }

    $produitModel->setMainImage(
        (int) $image['id_produit'],
        (int) $idImage
    );

    $produitModel->updateMainImage(
        (int) $image['id_produit'],
        $image['nom_fichier']
    );

    $_SESSION['success'] = 'L’image principale a été modifiée.';

    $this->redirect(
        '/Bridge/public/index.php?controller=proxy'
        . '&action=edit&id='
        . (int) $image['id_produit']
    );
}
}