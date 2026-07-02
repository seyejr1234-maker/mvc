<h1 class="text-center mb-4">Inscription</h1>

<div class="d-flex justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger" role="alert">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="registerAction" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Nom d'utilisateur</label>
                <input type="text" class="form-control" id="username" placeholder="Choisissez un nom d'utilisateur" name="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <input type="email" class="form-control" id="email" placeholder="Entrez votre adresse email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" placeholder="Choisissez un mot de passe (6 caractères min.)" name="password" required minlength="6">
            </div>
            <div class="mb-3">
                <label for="password_confirm" class="form-label">Confirmez le mot de passe</label>
                <input type="password" class="form-control" id="password_confirm" placeholder="Confirmez votre mot de passe" name="password_confirm" required minlength="6">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="accept_privacy" name="accept_privacy" required>
                <label class="form-check-label" for="accept_privacy">
                    J'accepte les
                    <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">conditions de confidentialité</a>
                </label>
            </div>
            <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
        </form>

        <p class="text-center mt-3">
            Vous avez déjà un compte ? <a href="login">Connectez-vous</a>
        </p>

    </div>
</div>

<!-- Modal des conditions de confidentialité -->
<div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="privacyModalLabel">Conditions de confidentialité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p>En créant un compte sur cette application, vous acceptez les conditions suivantes :</p>
                <ul>
                    <li>Les informations fournies (nom d'utilisateur, email, mot de passe) sont utilisées uniquement pour gérer votre compte et votre connexion à l'application.</li>
                    <li>Votre mot de passe est stocké de façon chiffrée (haché) et n'est jamais conservé en clair, ni visible par qui que ce soit.</li>
                    <li>Vos données ne sont ni vendues, ni partagées avec des tiers.</li>
                    <li>Vous pouvez demander la suppression de votre compte et de vos données à tout moment.</li>
                    <li>Un cookie "se souvenir de moi" peut être déposé sur votre navigateur si vous activez cette option lors de la connexion, afin de vous reconnecter automatiquement.</li>
                </ul>
                <p class="text-muted small">Document fourni à titre de projet académique.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">J'ai compris</button>
            </div>
        </div>
    </div>
</div>
