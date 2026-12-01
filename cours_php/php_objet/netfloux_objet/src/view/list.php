<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
?>

<?php require_once 'src/view/partial/_filters.php'; ?>

<h1 class="mb-4">Liste des films</h1>

<?php if (count($this->movies) > 0) { ?>
  <div class="row">
    <?php foreach ($this->movies as $movie) { ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 position-relative">
          <?php if (!empty($movie['picture'])) { ?>
            <div class="movie-image">
              <img
                src="src/public/pictures/<?= htmlspecialchars($movie['picture']) ?>"
                class="movie-image-background"
                alt=""
                aria-hidden="true">
              <img
                src="src/public/pictures/<?= htmlspecialchars($movie['picture']) ?>"
                class="movie-image-poster"
                alt="<?= htmlspecialchars($movie['title']) ?>">
            </div>
          <?php } else { ?>
            <div class="movie-placeholder">
              <i class="fa-solid fa-film"></i>
            </div>
          <?php } ?>

          <?php if (isset($_SESSION['user'])) { ?>
            <span class="badge badge-status <?= $movie['is_watched'] ? 'badge-success' : 'badge-warning' ?>">
              <?= $movie['is_watched'] ? 'Vu' : 'À voir' ?>
            </span>
          <?php } ?>

          <div class="card-body">
            <h5 class="card-title">
              <?= htmlspecialchars($movie['title']) ?>
            </h5>
            <p class="card-text">
              <?= htmlspecialchars($movie['cat_name']) ?>
            </p>
            <div class="card-text d-flex justify-content-between align-items-center mb-3">
              <small class="text-muted">
                <?= htmlspecialchars($movie['movie_year'] ?? 'Année inconnue') ?> -
                <?php
                if (!empty($movie['movie_time'])) {
                  $hours = (int) substr($movie['movie_time'], 0, 2);
                  $minutes = (int) substr($movie['movie_time'], 3, 2);

                  if ($hours > 0 && $minutes > 0) {
                    echo $hours . 'h' . $minutes;
                  } elseif ($hours > 0) {
                    echo $hours . 'h';
                  } else {
                    echo $minutes . 'min';
                  }
                } else {
                  echo 'Durée inconnue';
                }
                ?>
              </small>

              <div class="movie-rating">
                <?php if ($movie['rank'] == 0) { ?>
                  <small class="text-muted">Non noté</small>
                <?php } else { ?>
                  <?php
                  for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $movie['rank']) {
                      echo '★';
                    } else {
                      echo '☆';
                    }
                  }
                  ?>
                <?php } ?>
              </div>
            </div>

            <?php if (isset($_SESSION['user'])) { ?>
              <a
                href="?page=add&id=<?= $movie['id'] ?>"
                class="btn btn-light position-absolute"
                style="top: 10px; right: 10px; z-index: 1;"
                title="Modifier le film">
                <i class="fa-solid fa-pen"></i>
              </a>
            <?php } ?>

            <div class="d-flex justify-content-between">
              <a href="?page=movie&action=details&id=<?= $movie['id'] ?>" class="btn btn-primary">
                Voir détails
              </a>
              <?php if (!empty($movie['trailer'])) { ?>
                <a
                  href="https://www.youtube.com/watch?v=<?= htmlspecialchars($movie['trailer']) ?>"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="btn btn-info">
                  Bande-annonce
                </a>
              <?php } ?>

              <?php if (isset($_SESSION['user'])) { ?>
                <form
                  action="?page=delete"
                  method="POST"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce film ?')">
                  <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                  <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
<?php } ?>

<?php
require_once 'src/view/partial/_footer.php';
?>