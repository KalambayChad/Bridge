<div class="row justify-content-center">
    <div class="col-xl-8">

        <div class="mb-3">
            <a href="/Bridge/public/index.php?controller=proxy&action=index">
                ← Retour à mes produits
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">
                    Ajouter un produit
                </h1>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger">
                        <ul class="mb-0">

                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?= htmlspecialchars($error) ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>
                    </div>

                <?php endif; ?>

                <form
                    method="post"
                    action="/Bridge/public/index.php?controller=proxy&action=store"
                    enctype="multipart/form-data"
                    class="row g-3"
                >

                    <div class="col-md-8">
                        <label for="nom" class="form-label">
                            Nom du produit
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="nom"
                            name="nom"
                            value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="prix_base_usd" class="form-label">
                            Prix de base en USD
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="prix_base_usd"
                            name="prix_base_usd"
                            min="0.01"
                            step="0.01"
                            value="<?= htmlspecialchars($_POST['prix_base_usd'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="id_categorie" class="form-label">
                            Catégorie
                        </label>

                        <select
                            class="form-select"
                            id="id_categorie"
                            name="id_categorie"
                            required
                        >
                            <option value="">
                                Choisir une catégorie
                            </option>

                            <?php foreach ($categories as $categorie): ?>

                                <option
                                    value="<?= (int) $categorie['id_categorie'] ?>"
                                    <?= (
                                        (int) ($_POST['id_categorie'] ?? 0)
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
                        <label for="id_marque" class="form-label">
                            Marque
                        </label>

                        <select
                            class="form-select"
                            id="id_marque"
                            name="id_marque"
                            required
                        >
                            <option value="">
                                Choisir une marque
                            </option>

                            <?php foreach ($marques as $marque): ?>

                                <option
                                    value="<?= (int) $marque['id_marque'] ?>"
                                    <?= (
                                        (int) ($_POST['id_marque'] ?? 0)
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
                        <label for="stock" class="form-label">
                            Stock
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="stock"
                            name="stock"
                            min="0"
                            value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label for="images" class="form-label">
                          Images du produit
                        </label>

                        <input
                            type="file"
                            id="images"
                            name="images[]"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                            multiple 
                        >

                          <small class="text-muted">
                           Vous pouvez sélectionner plusieurs images.
                           La première sera utilisée comme image principale.
                          </small>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">
                            Description
                        </label>

                        <textarea
                            class="form-control"
                            id="description"
                            name="description"
                            rows="5"
                        ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="disponibilite"
                                name="disponibilite"
                                value="1"
                                <?= !isset($_POST['disponibilite'])
                                    || $_POST['disponibilite']
                                    ? 'checked'
                                    : '' ?>
                            >

                            <label
                                class="form-check-label"
                                for="disponibilite"
                            >
                                Produit disponible dans le catalogue
                            </label>
                        </div>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-primary">
                            Enregistrer le produit
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>