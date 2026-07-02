<header>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Mon deck de fighters</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="home">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="add_character_page">Création d'un combattant</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="lightFighters">Combattants de la Lumière</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="darkFighters">Combattants du coté obscur</a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <?php if (isLoggedIn()) : ?>
          <li class="nav-item d-flex align-items-center me-3">
            <span class="nav-link disabled">Connecté(e) en tant que <b><?= htmlspecialchars(getCurrentUsername()) ?></b></span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout">Déconnexion</a>
          </li>
        <?php else : ?>
          <li class="nav-item">
            <a class="nav-link" href="login">Connexion</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="register">Inscription</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
    </header>