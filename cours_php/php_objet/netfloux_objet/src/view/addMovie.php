<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
?>

<div class="add-movie-page">
  <div class="add-movie-card">

    <h1>Ajouter un film</h1>
    <h2>Recherchez votre film dans la base de données OMDb.</h2>

    <form action="index.php" method="get">
      <input type="hidden" name="action" value="addMovie">
      <input type="hidden" name="page" value="movie">

      <div class="input-group">
        <input
          type="text"
          name="search"
          class="form-control"
          placeholder="Ex. : Interstellar"
          value="<?= htmlspecialchars($this->search) ?>">

        <div class="input-group-append">
          <button class="btn btn-primary" type="submit">
            Rechercher
          </button>
        </div>
      </div>
    </form>

  </div>
</div>

<?php if (!empty($this->searchResult)) { ?>
  <div class="movie-search-results">
    <h2>Résultats de recherche</h2>

    <div class="row">
      <?php foreach ($this->searchResult as $movie) { ?>
        <div class="col-6 col-md-4 col-lg-3 mb-4">
          <div class="card movie-search-card h-100">

            <img
              src="<?= htmlspecialchars($movie['Poster']) ?>"
              class="card-img-top"
              alt="Affiche de <?= htmlspecialchars($movie['Title']) ?>">

            <div class="card-body">
              <h5 class="card-title">
                <?= htmlspecialchars($movie['Title']) ?>
              </h5>

              <p class="card-text">
                <?= htmlspecialchars($movie['Year']) ?>
              </p>

              <form action="?page=movie&action=addMovie" method="post" class="mt-auto">
                <input type="hidden" name="imdbID" value="<?= htmlspecialchars($movie['imdbID']) ?>">
                <button type="submit" class="btn btn-primary btn-block">
                  Ajouter
                </button>
              </form>
            </div>

          </div>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<?php
require_once 'src/view/partial/_footer.php';
?>