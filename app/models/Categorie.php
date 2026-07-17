<?php

declare(strict_types=1);

class Categorie extends Model
{
    public function getActive(): array
    {
        $stmt = $this->db->query(
            'SELECT id_categorie, nom, icone
             FROM categorie
             WHERE actif = 1
             ORDER BY nom ASC'
        );

        return $stmt->fetchAll();
    }
}