<?php
require_once 'src/view/partial/_head.php';
require_once 'src/view/partial/_header.php';
require_once 'src/view/partial/_alert.php';
?>

<?php if ($movie) { ?>

  <div class="card shadow-sm mt-4 movie-details-card">
    <div class="row no-gutters">
      <div class="col-md-5">
        <?php if (!empty($movie['picture'])) { ?>
          <div class="movie-details-image">
            <img
              src="<?= htmlspecialchars($movie['picture']) ?>"
              class="movie-details-background"
              alt=""
              aria-hidden="true">
            <img
              src="<?= htmlspecialchars($movie['picture']) ?>"
              class="movie-details-poster"
              alt="<?= htmlspecialchars($movie['title']) ?>">
          </div>
        <?php } else { ?>
          <div class="movie-placeholder movie-placeholder-details">
            <i class="fa-solid fa-film"></i>
          </div>
        <?php } ?>
      </div>

      <div class="col-md-7">
        <div class="card-body movie-details-body">
          <h1 class="card-title movie-details-title">
            <?= htmlspecialchars($movie['title']) ?>
          </h1>
          <p class="text-muted">
            <?= htmlspecialchars($movie['cat_name']) ?>
          </p>
          <hr>
          <p>
            <strong>Année :</strong>
            <?= $movie['movie_year'] ?: 'Non renseignée' ?>
          </p>
          <p>
            <strong>Durée :</strong>
            <?php
            if ($movie['movie_time'] !== null) {
              $hours = intdiv((int) $movie['movie_time'], 60);
              $minutes = (int) $movie['movie_time'] % 60;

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
          </p>
          <strong>Note :</strong>
          <?= $movie['rank'] == 0 ? 'Non noté' : $movie['rank'] . ' / 5' ?>
          </p>

          <?php if (isset($_SESSION['user'])) { ?>
            <div class="movie-details-actions">

              <form action="?page=movie&action=rank&id=<?= $movie['id'] ?>" method="POST" class="movie-details-form">
                <div class="form-group">
                  <label for="rank">Note du film</label>
                  <select name="rank" id="rank" class="form-control">
                    <?php if ($movie['rank'] == 0) { ?>
                      <option value="" selected disabled>Non noté</option>
                    <?php } ?>

                    <?php for ($i = 1; $i <= 5; $i++) { ?>
                      <option value="<?= $i ?>" <?= $movie['rank'] == $i ? 'selected' : '' ?>>
                        <?= $i ?> / 5
                      </option>
                    <?php } ?>
                  </select>
                </div>
                <button type="submit" name="save_rank" class="btn btn-outline-dark">
                  Enregistrer la note
                </button>
              </form>

              <form action="?page=movie&action=status&id=<?= $movie['id'] ?>" method="POST" class="movie-details-status">
                <?php if ($movie['is_watched'] == 0) { ?>
                  <button type="submit" name="toggle_watched" class="btn btn-success">
                    Marquer comme vu
                  </button>
                <?php } else { ?>
                  <button type="submit" name="toggle_watched" class="btn btn-warning">
                    Marquer comme non vu
                  </button>
                <?php } ?>
              </form>

            </div>
          <?php } ?>

          <hr>

          <h5 class="movie-details-section-title">Synopsis</h5>

          <p class="movie-details-summary">
            <?= !empty($movie['summary'])
              ? nl2br(htmlspecialchars($movie['summary']))
              : 'Aucun résumé disponible.' ?>
          </p>

          <div class="d-flex align-items-center flex-wrap">
            <!-- <?php if (!empty($movie['trailer'])) { ?>
              <a
                href="https://www.youtube.com/watch?v=<?= htmlspecialchars($movie['trailer']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-info mr-2 mb-2">
                <i class="fa-brands fa-youtube mr-1"></i>
                Bande-annonce
              </a>
            <?php } ?> -->

            <?php if (isset($_SESSION['user'])) { ?>
              <!-- <a
                href="?page=add&id=<?= $movie['id'] ?>"
                class="btn btn-warning mr-2 mb-2">
                <i class="fa-solid fa-pen"></i>
                Modifier
              </a> -->

              <form action="?page=movie&action=delete" method="POST" class="mr-2 mb-2"
                onsubmit="return confirm('Voulez-vous vraiment supprimer ce film ?')">
                <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                <button type="submit" class="btn btn-danger">
                  <i class="fa-solid fa-trash"></i>
                  Supprimer
                </button>
              </form>

            <?php } ?>
            <a href="?page=movie&action=list" class="btn btn-secondary mb-2">
              Retour à la liste
            </a>
          </div>

          <!-- <?php if (!empty($movie['trailer'])) { ?>
            <div class="mt-3 mb-3">
              <h5>Bande annonce</h5>
              <iframe
                width="100%"
                height="315"
                src="https://www.youtube.com/embed/<?= htmlspecialchars($movie['trailer']) ?>"
                title="Bande-annonce du film"
                frameborder="0"
                allowfullscreen>
              </iframe>
            </div>
          <?php } ?> -->
        </div>
      </div>
    </div>
  </div>
<?php } ?>

<?php
require_once 'src/view/partial/_footer.php';
?>