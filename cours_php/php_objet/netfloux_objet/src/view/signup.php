<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
?>

<form action="?page=user&action=adduser" method="post">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow-sm mt-4 netfloux-auth-card">
        <div class="card-body p-4">
          <h1 class="h3 text-center mb-4">Créer un compte</h1>

          <div class="form-group mb-3">
            <label for="pseudo">Pseudo</label>
            <input
              type="text"
              name="pseudo"
              id="pseudo"
              class="form-control"
              placeholder="Votre pseudo"
              required>
          </div>

          <div class="form-group mb-3">
            <label for="email">Adresse mail</label>
            <input
              type="email"
              name="email"
              id="email"
              class="form-control"
              placeholder="exemple@mail.com"
              required>
          </div>

          <div class="form-group mb-4">
            <label for="password">Mot de passe</label>
            <input
              type="password"
              name="password"
              id="password"
              class="form-control"
              placeholder="Votre mot de passe"
              required>
          </div>

          <button type="submit" class="btn btn-primary btn-block netfloux-auth-button">
            Créer mon compte
          </button>
        </div>

        <p class="ml-4 mb-4 netfloux-auth-link">
          Déjà un compte ? <a href="?page=user&action=signin">Se connecter</a>
        </p>
      </div>
    </div>
  </div>
</form>

<?php
require_once 'src/view/partial/_footer.php';
?>