<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Gestion des proxies</h2>

    </div>

    <?php if(empty($proxies)): ?>

        <div class="alert alert-info">
            Aucun proxy enregistré.
        </div>

    <?php else: ?>

    <table class="table table-striped table-hover align-middle">

        <thead class="table-dark">

            <tr>

                <th>Nom</th>

                <th>Email</th>

                <th>Téléphone</th>

                <th>Statut</th>

                <th width="180">Action</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($proxies as $proxy): ?>

            <tr>

                <td>

                    <?= htmlspecialchars($proxy['prenom']) ?>
                    <?= htmlspecialchars($proxy['nom']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($proxy['email']) ?>

                </td>

                <td>

                    <?= htmlspecialchars($proxy['telephone']) ?>

                </td>

                <td>

                    <?php

                    switch($proxy['statut_compte']){

                        case 'ACTIF':

                            echo '<span class="badge bg-success">ACTIF</span>';

                            break;

                        case 'EN_ATTENTE':

                            echo '<span class="badge bg-warning text-dark">EN ATTENTE</span>';

                            break;

                        case 'SUSPENDU':

                            echo '<span class="badge bg-danger">SUSPENDU</span>';

                            break;

                    }

                    ?>

                </td>

                <td>

                    <?php if($proxy['statut_compte']!='ACTIF'): ?>

                        <a
                            href="/Bridge/public/index.php?controller=admin&action=activate&id=<?= $proxy['id_utilisateur'] ?>"
                            class="btn btn-success btn-sm">

                            Valider

                        </a>

                    <?php endif; ?>

                    <?php if($proxy['statut_compte']=='ACTIF'): ?>

                        <a
                            href="/Bridge/public/index.php?controller=admin&action=suspend&id=<?= $proxy['id_utilisateur'] ?>"
                            class="btn btn-danger btn-sm">

                            Suspendre

                        </a>

                    <?php endif; ?>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <?php endif; ?>

</div>