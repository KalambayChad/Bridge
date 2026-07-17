<div class="row justify-content-center"><div class="col-lg-7"><div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-3">Créer un compte proxy</h1><div class="alert alert-info">Les proxies de cette version sont implantés en Chine. Le compte doit être validé par un administrateur.</div>
<?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="row g-3">
<div class="col-md-6"><label class="form-label">Nom</label><input class="form-control" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Prénom</label><input class="form-control" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">E-mail</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Téléphone</label><input class="form-control" name="telephone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Mot de passe</label><input type="password" class="form-control" name="mot_de_passe" required></div>
<div class="col-md-6"><label class="form-label">Confirmer</label><input type="password" class="form-control" name="confirmation" required></div>
<div class="col-12"><button class="btn btn-primary">Envoyer ma demande</button></div>
</form></div></div></div></div>
