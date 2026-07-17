<div class="row justify-content-center">
    <div class="col-xl-8">

        <div class="mb-3">
            <a href="/Bridge/public/index.php?controller=proxy&action=index">
                ← Retour à mes produits
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Modifier le produit</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form
                    method="post"
                    action="/Bridge/public/index.php?controller=proxy&action=update"
                    enctype="multipart/form-data"
                    class="row g-3"
                >
                    <input
                        type="hidden"
                        name="id_produit"
                        value="<?= (int) $produit['id_produit'] ?>"
                    >

                    <div class="col-md-8">
                        <label class="form-label">
                            Nom du produit
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="nom"
                            value="<?= htmlspecialchars($produit['nom']) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Prix en USD
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            name="prix_base_usd"
                            min="0.01"
                            step="0.01"
                            value="<?= htmlspecialchars(
                                (string) $produit['prix_base_usd']
                            ) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Catégorie
                        </label>

                        <select
                            class="form-select"
                            name="id_categorie"
                            required
                        >
                            <?php foreach ($categories as $categorie): ?>
                                <option
                                    value="<?= (int) $categorie['id_categorie'] ?>"
                                    <?= (
                                        (int) $produit['id_categorie']
                                        ===
                                        (int) $categorie['id_categorie']
                                    ) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($categorie['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Marque
                        </label>

                        <select
                            class="form-select"
                            name="id_marque"
                            required
                        >
                            <?php foreach ($marques as $marque): ?>
                                <option
                                    value="<?= (int) $marque['id_marque'] ?>"
                                    <?= (
                                        (int) $produit['id_marque']
                                        ===
                                        (int) $marque['id_marque']
                                    ) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($marque['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Stock
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            name="stock"
                            min="0"
                            value="<?= (int) $produit['stock'] ?>"
                            required
                        >
                    </div>

                    <div class="col-md-8">
                        <label
                            for="images"
                            class="form-label"
                        >
                            Ajouter de nouvelles images
                        </label>

                        <input
                            type="file"
                            id="images"
                            name="images[]"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                        >

                        <div class="form-text">
                            Maximum 5 images au total.
                            Formats autorisés : JPG, PNG et WEBP.
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            class="form-control"
                            name="description"
                            rows="5"
                        ><?= htmlspecialchars(
                            $produit['description'] ?? ''
                        ) ?></textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="disponibilite"
                                id="disponibilite"
                                value="1"
                                <?= (int) $produit['disponibilite'] === 1
                                    ? 'checked'
                                    : '' ?>
                            >

                            <label
                                class="form-check-label"
                                for="disponibilite"
                            >
                                Produit visible dans le catalogue
                            </label>
                        </div>
                    </div>

                    <div class="col-12">
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>

                <div class="mt-5">
                    <h2 class="h5 mb-3">
                        Images actuelles
                    </h2>

                    <?php if (!empty($images)): ?>

                        <div class="row g-3">

                            <?php foreach ($images as $image): ?>

                                <div class="col-sm-6 col-lg-4">
                                    <div class="card h-100 shadow-sm">

                                        <img
                                            src="/Bridge/public/uploads/<?= htmlspecialchars(
                                                $image['nom_fichier']
                                            ) ?>"
                                            class="card-img-top"
                                            alt="<?= htmlspecialchars(
                                                $produit['nom']
                                            ) ?>"
                                            style="height: 180px; object-fit: contain;"
                                        >

                                        <div class="card-body">

                                            <?php if (
                                                (int) $image['image_principale']
                                                === 1
                                            ): ?>

                                                <span class="badge text-bg-success mb-3">
                                                    <i class="bi bi-star-fill"></i>
                                                    Image principale
                                                </span>

                                            <?php else: ?>

                                                <form
                                                    method="post"
                                                    action="/Bridge/public/index.php?controller=proxy&action=setMainImage"
                                                    class="mb-2"
                                                >
                                                    <input
                                                        type="hidden"
                                                        name="id_image"
                                                        value="<?= (int) $image['id_image'] ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-outline-warning btn-sm w-100"
                                                    >
                                                        <i class="bi bi-star"></i>
                                                        Définir comme principale
                                                    </button>
                                                </form>

                                            <?php endif; ?>

                                            <?php if (count($images) > 1): ?>

                                                <form
                                                    method="post"
                                                    action="/Bridge/public/index.php?controller=proxy&action=deleteImage"
                                                    onsubmit="return confirm('Supprimer cette image ?');"
                                                >
                                                    <input
                                                        type="hidden"
                                                        name="id_image"
                                                        value="<?= (int) $image['id_image'] ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-outline-danger btn-sm w-100"
                                                    >
                                                        <i class="bi bi-trash"></i>
                                                        Supprimer
                                                    </button>
                                                </form>

                                            <?php endif; ?>

                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="alert alert-secondary">
                            Aucune image enregistrée pour ce produit.
                        </div>

                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>