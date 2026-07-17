<?php

declare(strict_types=1);

class Marque extends Model
{
    public function getActive(): array
    {
        $stmt = $this->db->query(
            'SELECT id_marque, nom
             FROM marque
             WHERE actif = 1
             ORDER BY nom ASC'
        );

        return $stmt->fetchAll();
    }
}