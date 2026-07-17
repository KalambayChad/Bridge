<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Mes produits</h1>

        <p class="text-muted mb-0">
            Gérez les produits que vous proposez sur Bridge.
        </p>
    </div>

    <a
        href="/Bridge/public/index.php?controller=proxy&action=create"
        class="btn btn-primary"
    >
        <i class="bi bi-plus-circle"></i>
        Ajouter un produit
    </a>
</div>

<?php if (empty($produits)): ?>

    <div class="alert alert-info">
        Vous n’avez encore ajouté aucun produit.
    </div>

<?php else: ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Marque</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($produits as $produit): ?>

                        <tr>
                            <td>
                                <?php if (!empty($produit['image'])): ?>

                                    <img
                                        src="/Bridge/public/uploads/<?= htmlspecialchars($produit['image']) ?>"
                                        alt="<?= htmlspecialchars($produit['nom']) ?>"
                                        width="70"
                                        height="70"
                                        class="rounded object-fit-cover"
                                    >

                                <?php else: ?>

                                    <div
                                        class="bg-light border rounded d-flex align-items-center justify-content-center"
                                        style="width: 70px; height: 70px;"
                                    >
                                        <i class="bi bi-image text-muted"></i>
                                    </div>

                                <?php endif; ?>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($produit['nom']) ?>
                                </strong>
                            </td>

                            <td>
                                <i class="bi <?= htmlspecialchars($produit['categorie_icone']) ?>"></i>
                                <?= htmlspecialchars($produit['categorie_nom']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($produit['marque_nom']) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float) $produit['prix_base_usd'],
                                    2,
                                    ',',
                                    ' '
                                ) ?> USD
                            </td>

                            <td>
                                <?= (int) $produit['stock'] ?>
                            </td>

                            <td>
                                <?php if ((int) $produit['disponibilite'] === 1): ?>

                                    <span class="badge bg-success">
                                        Disponible
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">
                                        Indisponible
                                    </span>

                                <?php endif; ?>
                            </td>
                            <td>
    <div class="d-flex flex-wrap gap-2">

        <a
            href="/Bridge/public/index.php?controller=proxy&action=edit&id=<?= (int) $produit['id_produit'] ?>"
            class="btn btn-outline-primary btn-sm"
        >
            <i class="bi bi-pencil"></i>
            Modifier
        </a>

        <form
            method="post"
            action="/Bridge/public/index.php?controller=proxy&action=toggle"
        >
            <input
                type="hidden"
                name="id_produit"
                value="<?= (int) $produit['id_produit'] ?>"
            >

            <button class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-eye-slash"></i>

                <?= (int) $produit['disponibilite'] === 1
                    ? 'Masquer'
                    : 'Publier' ?>
            </button>
        </form>

        <form
            method="post"
            action="/Bridge/public/index.php?controller=proxy&action=delete"
            onsubmit="return confirm('Supprimer définitivement ce produit ?');"
        >
            <input
                type="hidden"
                name="id_produit"
                value="<?= (int) $produit['id_produit'] ?>"
            >

            <button class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash"></i>
                Supprimer
            </button>
        </form>

    </div>
</td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>

<?php endif; ?>