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
        <div class="card h-100 position-relative border-0 shadow-sm movie-card">
          <?php if (!empty($movie['picture'])) { ?>
            <div class="movie-image">
              <img
                src="<?= htmlspecialchars($movie['picture']) ?>"
                class="movie-image-background"
                alt=""
                aria-hidden="true">
              <img
                src="<?= htmlspecialchars($movie['picture']) ?>"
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

          <div class="card-body d-flex flex-column">
            <h5 class="card-title font-weight-bold">
              <?= htmlspecialchars($movie['title']) ?>
            </h5>
            <p class="card-text text-muted">
              <?= htmlspecialchars($movie['cat_name'] ?? 'Sans catégorie') ?>
            </p>
            <div class="card-text d-flex justify-content-between align-items-center mb-3">
              <small class="text-muted">
                <p class="card-text">
                  <?= htmlspecialchars((string) $movie['movie_year']) ?>
                  <span>-</span>
                  <?php
                  if ($movie['movie_time'] !== null) {
                    $hours = intdiv((int) $movie['movie_time'], 60);
                    $minutes = (int) $movie['movie_time'] % 60;

                    if ($hours > 0) {
                      echo $hours . 'h' . str_pad((string) $minutes, 2, '0', STR_PAD_LEFT);
                    } else {
                      echo $minutes . 'min';
                    }
                  } else {
                    echo 'Inconnue';
                  }
                  ?>
                </p>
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

            <!-- <?php if (isset($_SESSION['user'])) { ?>
              <a
                href="?page=add&id=<?= $movie['id'] ?>"
                class="btn btn-light position-absolute"
                style="top: 10px; right: 10px; z-index: 1;"
                title="Modifier le film">
                <i class="fa-solid fa-pen"></i>
              </a>
            <?php } ?> -->

            <div class="d-flex justify-content-between align-items-center mt-auto pt-3">
              <a href="?page=movie&action=details&id=<?= $movie['id'] ?>" class="btn btn-primary">
                Voir détails
              </a>
              <!-- <?php if (!empty($movie['trailer'])) { ?>
                <a
                  href="https://www.youtube.com/watch?v=<?= htmlspecialchars($movie['trailer']) ?>"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="btn btn-info">
                  Bande-annonce
                </a>
              <?php } ?> -->

              <?php if (isset($_SESSION['user'])) { ?>
                <form
                  action="?page=movie&action=delete"
                  method="POST"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce film ?')">

                  <input type="hidden" name="id" value="<?= $movie['id'] ?>">

                  <button type="submit" class="btn btn-outline-danger">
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