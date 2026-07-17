<div class="mb-3">
    <a href="/Bridge/public/index.php?controller=produit&action=index">
        <i class="bi bi-arrow-left"></i> Retour au catalogue
    </a>
</div>

<div class="card shadow-sm overflow-hidden">
    <div class="row g-0">
        <div class="col-lg-5">
           <?php if (!empty($images)): ?>

    <div
        id="carouselProduit"
        class="carousel slide"
    >
        <div class="carousel-inner rounded border">

            <?php foreach ($images as $index => $image): ?>

                <div
                    class="carousel-item <?= $index === 0 ? 'active' : '' ?>"
                >
                    <img
                        src="/Bridge/public/uploads/<?= htmlspecialchars($image['nom_fichier']) ?>"
                        class="d-block w-100"
                        alt="<?= htmlspecialchars($produit['nom']) ?>"
                        style="height: 450px; object-fit: contain;"
                    >
                </div>

            <?php endforeach; ?>

        </div>

        <?php if (count($images) > 1): ?>

            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselProduit"
                data-bs-slide="prev"
            >
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Image précédente</span>
            </button>

            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#carouselProduit"
                data-bs-slide="next"
            >
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Image suivante</span>
            </button>

        <?php endif; ?>

    </div>

        <?php elseif (!empty($produit['image'])): ?>

          <img
                 src="/Bridge/public/uploads/<?= htmlspecialchars($produit['image']) ?>"
                class="img-fluid rounded border"
               alt="<?= htmlspecialchars($produit['nom']) ?>"
              >

        <?php else: ?>

            <div class="bg-light border rounded p-5 text-center">
            <i class="bi bi-image fs-1 text-muted"></i>
           </div>

        <?php endif; ?>
        </div>

        <div class="col-lg-7">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex gap-2 flex-wrap mb-3">
                    <span class="badge text-bg-light">
                        <i class="bi <?= htmlspecialchars($produit['categorie_icone']) ?>"></i>
                        <?= htmlspecialchars($produit['categorie']) ?>
                    </span>
                    <span class="badge text-bg-secondary">
                        <?= htmlspecialchars($produit['marque']) ?>
                    </span>
                </div>

                <h1 class="display-6 fw-bold"><?= htmlspecialchars($produit['nom']) ?></h1>

                <p class="lead text-primary fw-semibold">
                    <?= number_format((float) $produit['prix_base_usd'], 2, ',', ' ') ?> USD
                </p>

                <p><?= nl2br(htmlspecialchars($produit['description'] ?? 'Aucune description.')) ?></p>

                <dl class="row mt-4">
                    <dt class="col-sm-4">Stock disponible</dt>
                    <dd class="col-sm-8"><?= (int) $produit['stock'] ?></dd>
                </dl>

                <?php if (!isset($_SESSION['user'])): ?>
                    <div class="alert alert-info mt-4">
                        Connectez-vous comme client pour ajouter ce produit au panier.
                    </div>
                    <a class="btn btn-primary" href="/Bridge/public/index.php?controller=auth&action=login">
                        Se connecter
                    </a>
                    <a class="btn btn-outline-primary" href="/Bridge/public/index.php?controller=auth&action=registerClient">
                        Créer un compte
                    </a>
                <?php elseif (($_SESSION['user']['role'] ?? '') === 'CLIENT'): ?>
                    <a
                        class="btn btn-primary"
                        href="/Bridge/public/index.php?controller=panier&action=add&id=<?= (int) $produit['id_produit'] ?>"
                    >
                        <i class="bi bi-cart-plus"></i> Ajouter au panier
                    </a>
                <?php else: ?>
                    <div class="alert alert-secondary mt-4 mb-0">
                        L’ajout au panier est réservé aux clients.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
