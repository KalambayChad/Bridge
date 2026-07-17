<?php

declare(strict_types=1);

class Produit extends Model
{
    public function getByProxy(int $idProxy): array
    {
        $sql = 'SELECT
                    p.id_produit,
                    p.nom,
                    p.description,
                    p.prix_base_usd,
                    p.stock,
                    p.image,
                    p.disponibilite,
                    p.date_creation,
                    c.nom AS categorie_nom,
                    c.icone AS categorie_icone,
                    m.nom AS marque_nom
                FROM produit p
                INNER JOIN categorie c
                    ON c.id_categorie = p.id_categorie
                INNER JOIN marque m
                    ON m.id_marque = p.id_marque
                WHERE p.id_proxy = :id_proxy
                ORDER BY p.date_creation DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_proxy' => $idProxy,
        ]);

        return $stmt->fetchAll();
    }

    public function create(array $data): int
{
    $sql = 'INSERT INTO produit (
                nom,
                id_categorie,
                id_marque,
                description,
                prix_base_usd,
                stock,
                image,
                disponibilite,
                id_proxy
            )
            VALUES (
                :nom,
                :id_categorie,
                :id_marque,
                :description,
                :prix_base_usd,
                :stock,
                :image,
                :disponibilite,
                :id_proxy
            )';

    $stmt = $this->db->prepare($sql);

    $success = $stmt->execute([
        'nom' => $data['nom'],
        'id_categorie' => $data['id_categorie'],
        'id_marque' => $data['id_marque'],
        'description' => $data['description'] !== ''
            ? $data['description']
            : null,
        'prix_base_usd' => $data['prix_base_usd'],
        'stock' => $data['stock'],
        'image' => $data['image'],
        'disponibilite' => $data['disponibilite'],
        'id_proxy' => $data['id_proxy'],
    ]);

    if (!$success) {
        return 0;
    }

    return (int) $this->db->lastInsertId();
}

    public function getPublicCatalogue(
        string $search = '',
        string $categorie = ''
    ): array {
        $sql = 'SELECT
                    p.id_produit,
                    p.nom,
                    p.description,
                    p.prix_base_usd,
                    p.stock,
                    p.image,
                    p.disponibilite,
                    c.nom AS categorie,
                    c.icone AS categorie_icone,
                    m.nom AS marque
                FROM produit p
                INNER JOIN categorie c
                    ON c.id_categorie = p.id_categorie
                INNER JOIN marque m
                    ON m.id_marque = p.id_marque
                INNER JOIN utilisateur u
                    ON u.id_utilisateur = p.id_proxy
                WHERE p.disponibilite = 1
                  AND p.stock > 0
                  AND c.actif = 1
                  AND m.actif = 1
                  AND u.role = "PROXY"
                  AND u.statut_compte = "ACTIF"';

        $params = [];

        if ($search !== '') {
            $sql .= ' AND (
                        p.nom LIKE :search
                        OR p.description LIKE :search
                        OR c.nom LIKE :search
                        OR m.nom LIKE :search
                      )';

            $params['search'] = '%' . $search . '%';
        }

        if ($categorie !== '') {
            $sql .= ' AND c.nom = :categorie';
            $params['categorie'] = $categorie;
        }

        $sql .= ' ORDER BY p.date_creation DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query(
            'SELECT nom
             FROM categorie
             WHERE actif = 1
             ORDER BY nom ASC'
        );

        return array_column($stmt->fetchAll(), 'nom');
    }

    public function findPublicById(int $id): ?array
    {
        $sql = 'SELECT
                    p.id_produit,
                    p.nom,
                    p.description,
                    p.prix_base_usd,
                    p.stock,
                    p.image,
                    p.disponibilite,
                    c.nom AS categorie,
                    c.icone AS categorie_icone,
                    m.nom AS marque
                FROM produit p
                INNER JOIN categorie c
                    ON c.id_categorie = p.id_categorie
                INNER JOIN marque m
                    ON m.id_marque = p.id_marque
                INNER JOIN utilisateur u
                    ON u.id_utilisateur = p.id_proxy
                WHERE p.id_produit = :id
                  AND p.disponibilite = 1
                  AND u.role = "PROXY"
                  AND u.statut_compte = "ACTIF"
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
        ]);

        $produit = $stmt->fetch();

        return $produit ?: null;
    }

    public function findByProxy(int $idProduit, int $idProxy): ?array
{
    $sql = 'SELECT *
            FROM produit
            WHERE id_produit = :id_produit
              AND id_proxy = :id_proxy
            LIMIT 1';

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        'id_produit' => $idProduit,
        'id_proxy' => $idProxy,
    ]);

    $produit = $stmt->fetch();

    return $produit ?: null;
}

public function updateByProxy(
    int $idProduit,
    int $idProxy,
    array $data
): bool {
    $sql = 'UPDATE produit
            SET nom = :nom,
                id_categorie = :id_categorie,
                id_marque = :id_marque,
                description = :description,
                prix_base_usd = :prix_base_usd,
                stock = :stock,
                disponibilite = :disponibilite,
                image = :image
            WHERE id_produit = :id_produit
              AND id_proxy = :id_proxy';

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'nom' => $data['nom'],
        'id_categorie' => $data['id_categorie'],
        'id_marque' => $data['id_marque'],
        'description' => $data['description'] ?: null,
        'prix_base_usd' => $data['prix_base_usd'],
        'stock' => $data['stock'],
        'disponibilite' => $data['disponibilite'],
        'image' => $data['image'],
        'id_produit' => $idProduit,
        'id_proxy' => $idProxy,
    ]);
}

public function toggleAvailability(
    int $idProduit,
    int $idProxy
): bool {
    $sql = 'UPDATE produit
            SET disponibilite = IF(disponibilite = 1, 0, 1)
            WHERE id_produit = :id_produit
              AND id_proxy = :id_proxy';

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'id_produit' => $idProduit,
        'id_proxy' => $idProxy,
    ]);
}

public function deleteByProxy(
    int $idProduit,
    int $idProxy
): bool {
    $sql = 'DELETE FROM produit
            WHERE id_produit = :id_produit
              AND id_proxy = :id_proxy';

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'id_produit' => $idProduit,
        'id_proxy' => $idProxy,
    ]);
}

public function addImage(
    int $idProduit,
    string $nomFichier,
    bool $imagePrincipale = false,
    int $ordreAffichage = 0
): bool {
    $sql = "
        INSERT INTO produit_image (
            id_produit,
            nom_fichier,
            image_principale,
            ordre_affichage
        )
        VALUES (
            :id_produit,
            :nom_fichier,
            :image_principale,
            :ordre_affichage
        )
    ";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':id_produit' => $idProduit,
        ':nom_fichier' => $nomFichier,
        ':image_principale' => $imagePrincipale ? 1 : 0,
        ':ordre_affichage' => $ordreAffichage,
    ]);
}
public function getImages(int $idProduit): array
{
    $sql = 'SELECT
                id_image,
                id_produit,
                nom_fichier,
                image_principale,
                ordre_affichage
            FROM produit_image
            WHERE id_produit = :id_produit
            ORDER BY
                image_principale DESC,
                ordre_affichage ASC,
                id_image ASC';

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        'id_produit' => $idProduit,
    ]);

    return $stmt->fetchAll();
}
public function deleteImage(int $idImage): bool
{
    $stmt = $this->db->prepare(
        'DELETE FROM produit_image
         WHERE id_image = :id_image'
    );

    return $stmt->execute([
        'id_image' => $idImage,
    ]);
}

public function findImage(int $idImage): ?array
{
    $stmt = $this->db->prepare(
        'SELECT *
         FROM produit_image
         WHERE id_image = :id_image
         LIMIT 1'
    );

    $stmt->execute([
        'id_image' => $idImage,
    ]);

    $image = $stmt->fetch();

    return $image ?: null;
}

public function updateMainImage(
    int $idProduit,
    string $nomFichier
): bool {

    $stmt = $this->db->prepare(
        'UPDATE produit
         SET image = :image
         WHERE id_produit = :id_produit'
    );

    return $stmt->execute([
        'image' => $nomFichier,
        'id_produit' => $idProduit,
    ]);
}

public function getProductImages(int $idProduit): array
{
    return $this->getImages($idProduit);
}

public function setMainImage(
    int $idProduit,
    int $idImage
): bool {
    $this->db->beginTransaction();

    try {
        $stmt = $this->db->prepare(
            'UPDATE produit_image
             SET image_principale = 0
             WHERE id_produit = :id_produit'
        );

        $stmt->execute([
            'id_produit' => $idProduit,
        ]);

        $stmt = $this->db->prepare(
            'UPDATE produit_image
             SET image_principale = 1
             WHERE id_image = :id_image
               AND id_produit = :id_produit'
        );

        $stmt->execute([
            'id_image' => $idImage,
            'id_produit' => $idProduit,
        ]);

        $this->db->commit();

        return true;
    } catch (Throwable $exception) {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        throw $exception;
    }
}
}