<?php

declare(strict_types=1);

class Utilisateur extends Model
{
    public function findByEmail(string $email): ?array
    {
        $sql = 'SELECT u.*, t.pays, t.devise_affichage
                FROM utilisateur u
                LEFT JOIN tarif_destination t
                    ON t.id_tarif = u.id_tarif
                WHERE u.email = :email
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*)
             FROM utilisateur
             WHERE email = :email'
        );

        $stmt->execute(['email' => $email]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function createClient(array $data): int
    {
        $sql = 'INSERT INTO utilisateur (
                    nom,
                    prenom,
                    email,
                    telephone,
                    mot_de_passe,
                    role,
                    statut_compte,
                    id_tarif
                )
                VALUES (
                    :nom,
                    :prenom,
                    :email,
                    :telephone,
                    :mot_de_passe,
                    "CLIENT",
                    "ACTIF",
                    :id_tarif
                )';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'] ?: null,
            'mot_de_passe' => password_hash(
                $data['mot_de_passe'],
                PASSWORD_DEFAULT
            ),
            'id_tarif' => $data['id_tarif'],
        ]);

        $id = (int) $this->db->lastInsertId();

        $stmt = $this->db->prepare(
            'INSERT INTO panier (id_client)
             VALUES (:id_client)'
        );

        $stmt->execute([
            'id_client' => $id,
        ]);

        return $id;
    }

    public function createProxy(array $data): int
    {
        $sql = 'INSERT INTO utilisateur (
                    nom,
                    prenom,
                    email,
                    telephone,
                    mot_de_passe,
                    role,
                    statut_compte,
                    id_tarif
                )
                VALUES (
                    :nom,
                    :prenom,
                    :email,
                    :telephone,
                    :mot_de_passe,
                    "PROXY",
                    "EN_ATTENTE",
                    NULL
                )';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'] ?: null,
            'mot_de_passe' => password_hash(
                $data['mot_de_passe'],
                PASSWORD_DEFAULT
            ),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getAllProxies(): array
    {
        $sql = 'SELECT
                    id_utilisateur,
                    nom,
                    prenom,
                    email,
                    telephone,
                    statut_compte,
                    date_creation
                FROM utilisateur
                WHERE role = "PROXY"
                ORDER BY date_creation DESC';

        return $this->db->query($sql)->fetchAll();
    }

    public function activateProxy(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET statut_compte = "ACTIF"
             WHERE id_utilisateur = :id
               AND role = "PROXY"'
        );

        return $stmt->execute([
            'id' => $id,
        ]);
    }

    public function suspendProxy(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE utilisateur
             SET statut_compte = "SUSPENDU"
             WHERE id_utilisateur = :id
               AND role = "PROXY"'
        );

        return $stmt->execute([
            'id' => $id,
        ]);
    }
}