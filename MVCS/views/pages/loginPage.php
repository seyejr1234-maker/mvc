<h1 class="text-center mb-4">Connexion</h1>

<div class="d-flex justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">

        <?php if (!empty($_GET['registered'])) : ?>
            <div class="alert alert-success" role="alert">
                Votre compte a été créé avec succès ! Vous pouvez maintenant vous connecter.
            </div>
        <?php endif; ?>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger" role="alert">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="loginAction" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Nom d'utilisateur</label>
                <input type="text" class="form-control" id="username" placeholder="Entrez votre nom d'utilisateur" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" placeholder="Entrez votre mot de passe" name="password" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me">
                <label class="form-check-label" for="remember_me">Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
        </form>

        <p class="text-center mt-3">
            Vous n'avez pas de compte ? <a href="register">Inscrivez-vous</a>
        </p>

    </div>
</div>
