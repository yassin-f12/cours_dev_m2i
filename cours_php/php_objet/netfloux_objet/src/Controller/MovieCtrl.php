<?php

declare(strict_types=1);

class MovieCtrl
{
  private array $movies = [];
  private string | null $msgError = null;
  private string | null $msgSuccess = null;
  public MovieModel $movieModel;


  public function __construct()
  {
    $this->movieModel = new MovieModel();
  }

  public function manage(): void
  {
    $action = filter_input(INPUT_GET, "action");

    if ($action === 'list') {
      $this->showMovies();
    } elseif ($action === 'details') {
      $this->showDetails();
    } else {
      require_once 'src/view/home.php';
    }
  }

  private function showMovies(): void
  {

    $temp = $this->movieModel->getAllMovies();

    if ($temp === null) {
      $this->msgError = 'Impossible de récupérer les films pour le moment';
    } else {
      $this->movies = $temp;
      if (count($this->movies) > 0) {
        $nbrMovies = count($this->movies);
        $plus = $nbrMovies > 1 ? 's' : '';
        $this->msgSuccess = "$nbrMovies film$plus trouvé$plus.";
      } else {
        $this->msgError = "Aucun film n'a été trouvé.";
      }
    }

    require_once "src/view/list.php";
  }

  private function showDetails(): void
  {
    $id = filter_input(INPUT_GET, "id");

    if (!$id || filter_var($id, FILTER_VALIDATE_INT) === false) {
      $this->msgError = "Identifiant du film invalide.";
    } else {
      $movie = $this->movieModel->getMovieById((int)$id);

      if ($movie === null) {
        $this->msgError = "Impossible de récupérer les détails du film.";
      } elseif ($movie === false) {
        $this->msgError = "Film introuvable.";
      }
    }

    require_once "src/view/details.php";
  }
}
