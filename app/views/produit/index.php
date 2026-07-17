<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="h2 mb-1">Catalogue des produits</h1>
            <p class="text-muted mb-0">Découvrez les produits proposés sur Bridge.</p>
        </div>

        <?php if (!isset($_SESSION['user'])): ?>
            <a class="btn btn-primary" href="/Bridge/public/index.php?controller=auth&action=registerClient">
                Créer un compte client
            </a>
        <?php endif; ?>
    </div>
</section>

<form method="get" class="card card-body shadow-sm mb-4">
    <input type="hidden" name="controller" value="produit">
    <input type="hidden" name="action" value="index">

    <div class="row g-3">
        <div class="col-lg-6">
            <label for="recherche" class="form-label">Rechercher</label>
            <input
                type="search"
                class="form-control"
                id="recherche"
                name="recherche"
                placeholder="Nom, marque, description..."
                value="<?= htmlspecialchars($search) ?>"
            >
        </div>

        <div class="col-lg-4">
            <label for="categorie" class="form-label">Catégorie</label>
            <select class="form-select" id="categorie" name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $categorie): ?>
                    <option
                        value="<?= htmlspecialchars($categorie) ?>"
                        <?= $categorieSelectionnee === $categorie ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($categorie) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-lg-2 d-flex align-items-end">
            <button class="btn btn-dark w-100">
                <i class="bi bi-funnel"></i> Filtrer
            </button>
        </div>
    </div>

    <?php if ($search !== '' || $categorieSelectionnee !== ''): ?>
        <div class="mt-3">
            <a href="/Bridge/public/index.php?controller=produit&action=index" class="small">
                Réinitialiser les filtres
            </a>
        </div>
    <?php endif; ?>
</form>

<?php if (empty($produits)): ?>
    <div class="alert alert-info">
        Aucun produit disponible pour le moment.
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($produits as $produit): ?>
            <div class="col-sm-6 col-lg-4">
                <article class="card h-100 shadow-sm product-card">
                    <?php if (!empty($produit['image'])): ?>
                        <img
                            src="/Bridge/public/uploads/<?= htmlspecialchars($produit['image']) ?>"
                            class="card-img-top product-image"
                            alt="<?= htmlspecialchars($produit['nom']) ?>"
                        >
                    <?php else: ?>
                        <div class="product-placeholder">
                            <i class="bi bi-image fs-1"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge text-bg-light">
                                <i class="bi <?= htmlspecialchars($produit['categorie_icone']) ?>"></i>
                                <?= htmlspecialchars($produit['categorie']) ?>
                            </span>
                            <span class="small text-muted"><?= htmlspecialchars($produit['marque']) ?></span>
                        </div>

                        <h2 class="h5"><?= htmlspecialchars($produit['nom']) ?></h2>

                        <p class="text-muted small flex-grow-1">
                            <?= htmlspecialchars(mb_strimwidth($produit['description'] ?? '', 0, 120, '…')) ?>
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <strong class="fs-5">
                                <?= number_format((float) $produit['prix_base_usd'], 2, ',', ' ') ?> USD
                            </strong>

                            <a
                                class="btn btn-outline-primary"
                                href="/Bridge/public/index.php?controller=produit&action=show&id=<?= (int) $produit['id_produit'] ?>"
                            >
                                Voir
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
