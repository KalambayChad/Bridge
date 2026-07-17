<div class="row justify-content-center"><div class="col-md-6 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-4 text-center">Connexion</h1>
<?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post">
<div class="mb-3"><label class="form-label">Adresse e-mail</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></div>
<div class="mb-3"><label class="form-label">Mot de passe</label><input type="password" class="form-control" name="mot_de_passe" required></div>
<button class="btn btn-primary w-100">Se connecter</button>
</form><hr>
<div class="d-grid gap-2">
<a class="btn btn-outline-primary" href="/Bridge/public/index.php?controller=auth&action=registerClient">Créer un compte client</a>
<a class="btn btn-outline-secondary" href="/Bridge/public/index.php?controller=auth&action=registerProxy">Devenir proxy</a>
</div></div></div></div></div>
