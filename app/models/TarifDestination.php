<?php

declare(strict_types=1);

class TarifDestination extends Model
{
    public function getActive(): array
    {
        $stmt = $this->db->query(
            'SELECT id_tarif, pays, devise_affichage
             FROM tarif_destination
             WHERE actif = 1
             ORDER BY pays'
        );
        return $stmt->fetchAll();
    }
}
