<?php

declare(strict_types=1);

class MovieCtrl implements ControllerInterface
{
  private array $movies = [];
  private array $categories = [];
  private array $searchResult = [];
  private array $omdbGenres = [
    'Action'    => 'Action',
    'Adventure' => 'Aventure',
    'Comedy'    => 'Comédie',
    'Drama'     => 'Drame',
    'Horror'    => 'Horreur',
    'Romance'   => 'Romantique',
    'Sci-Fi'    => 'Science-fiction',
    'Thriller'  => 'Thriller',
    'Western'   => 'Western',
    'Fantasy'   => 'Fantastique',
  ];

  private string | null $msgError = null;
  private string | null $msgSuccess = null;
  private string $search = "";

  public MovieModel $movieModel;
  public CategoryModel $categoryModel;
  private OmdbService $omdbService;

  public function __construct()
  {
    $this->movieModel = new MovieModel();
    $this->categoryModel = new CategoryModel();
  }

  public function manage(): void
  {

    $action = filter_input(INPUT_GET, "action");

    if ($action === 'list') {
      $this->showMovies();
    } elseif ($action === 'details') {
      $this->showDetails();
    } elseif ($action === 'status') {
      $this->updateStatus();
    } elseif ($action === 'rank') {
      $this->updateRank();
    } elseif ($action === 'addMovie') {
      $this->addMovie();
    } elseif ($action === 'delete') {
      $this->deleteMovie();
    } else {
      require_once 'src/view/home.php';
    }
  }

  private function showMovies(): void
  {
    $search = trim($_GET['search'] ?? '');
    $category = $_GET['category'] ?? '';
    $year = $_GET['year'] ?? '';
    $status = $_GET['status'] ?? '';
    $sort = $_GET['sort'] ?? 'title_asc';

    $this->categories = $this->categoryModel->getAllCategories() ?? [];

    $temp = $this->movieModel->getAllMovies(
      $search,
      $category,
      $year,
      $status,
      $sort
    );

    if ($temp === null) {
      $this->msgError = 'Impossible de récupérer les films pour le moment.';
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

  private function updateStatus(): void
  {
    $id = filter_input(INPUT_GET, "id");

    if (!$id || filter_var($id, FILTER_VALIDATE_INT) === false) {
      $this->msgError = "Identifiant du film invalide.";
    } elseif (!isset($_SESSION['user'])) {
      $this->msgError = "Vous devez être connecté pour modifier le statut.";
    } elseif (!isset($_POST['toggle_watched'])) {
      $this->msgError = "Action invalide.";
    } else {
      $result = $this->movieModel->changeStatus((int)$id);

      if ($result === false) {
        $this->msgError = "Impossible de modifier le statut du film.";
      } else {
        $this->msgSuccess = "Le statut du film a bien été modifié.";
      }
    }

    $this->showDetails();
  }

  private function updateRank(): void
  {
    $id = filter_input(INPUT_GET, "id");

    if (!$id || filter_var($id, FILTER_VALIDATE_INT) === false) {
      $this->msgError = "Identifiant du film invalide.";
    } elseif (!isset($_SESSION['user'])) {
      $this->msgError = "Vous devez être connecté pour modifier la note.";
    } elseif (!isset($_POST['save_rank'])) {
      $this->msgError = "Action invalide.";
    } else {
      $rank = filter_var($_POST['rank'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5]
      ]);

      if ($rank === false) {
        $this->msgError = "La note doit être un nombre entier entre 1 et 5.";
      } else {
        $result = $this->movieModel->changeRank($rank, (int) $id);

        if ($result === false) {
          $this->msgError = "Impossible de modifier la note du film.";
        } else {
          $this->msgSuccess = "La note du film a bien été modifiée.";
        }
      }
    }

    $this->showDetails();
  }

  private function addMovie(): void
  {
    if (!isset($_SESSION['user'])) {
      $this->msgError = "Vous devez être connecté pour ajouter un film.";
      require_once 'src/view/signin.php';
      return;
    }

    $this->omdbService = new OmdbService();
    $categories = $this->categoryModel->getAllCategories();

    if ($categories === null) {
      $this->msgError = "Impossible de récupérer les catégories.";
      $this->categories = [];
    } else {
      $this->categories = $categories;
    }

    $imdbId = filter_input(INPUT_POST, "imdbID");

    if (is_string($imdbId)) {
      $this->addMovieFromOmdb(trim($imdbId));
    }


    $this->searchOmdb();
    require_once "src/view/addMovie.php";
  }

  private function searchOmdb(): void
  {
    $search = filter_input(INPUT_GET, "search");
    $this->search = is_string($search) ? trim($search) : "";

    if ($this->search == '') {
      return;
    }

    $this->searchResult = $this->omdbService->search($this->search);

    if (empty($this->searchResult)) {
      $this->msgError = "Aucun film trouvé pour : $this->search";
    }
  }

  private function addMovieFromOmdb(string $imdbId): void
  {
    if (!isset($_SESSION['user'])) {
      $this->msgError = "Vous devez être connecté pour ajouter un film.";
      require_once 'src/view/signin.php';
      exit;
    }

    $movie = $this->omdbService->getMovie($imdbId);

    if ($movie === null) {
      $this->msgError = "Ce film est introuvable sur OMDb";
      return;
    }

    if ($this->movieModel->movieExists($imdbId)) {
      $this->msgError = "Le film " . $movie['title'] . " existe déjà dans votre bibliothèque.";
      return;
    }

    $category = $this->findCategory($movie['genres']);

    $added = $this->movieModel->addMovie(
      $movie['title'],
      $movie['summary'],
      $movie['year'],
      $movie['time'],
      $movie['picture'],
      $category['id'] ?? null,
      $imdbId
    );

    if ($added) {
      $this->msgSuccess = "Film " . $movie['title'] . " ajouté" . ($category ? ' dans la catégorie ' . $category['cat_name'] : ', sans catégorie.');

      header('Location: index.php?page=movie&action=list');
      exit;
    } else {
      $this->msgError = "Le film " . $movie['title'] . " n'a pas pu être enregistré.";
    }
  }

  private function findCategory(array $genres): array | null
  {
    foreach ($genres as $genre) {
      $genre = trim($genre);
      $categoryName = $this->omdbGenres[$genre] ?? null;

      if ($categoryName === null) {
        continue;
      }

      foreach ($this->categories as $category) {
        if ($category['cat_name'] === $categoryName) {
          return $category;
        }
      }
    }

    return null;
  }

  private function deleteMovie(): void
  {
    $id = filter_input(INPUT_POST, "id");

    if (!isset($_SESSION['user'])) {
      $this->msgError = "Vous devez être connecté pour supprimer un film.";
    } elseif ($id === false || $id === null || $id <= 0) {
      $this->msgError = "Identifiant du film invalide.";
    } else {
      $result = $this->movieModel->deleteMovie((int) $id);

      if ($result) {
        $this->msgSuccess = "Le film a bien été supprimé.";
      } else {
        $this->msgError = "Impossible de supprimer ce film.";
      }
    }

    header('Location: index.php?page=movie&action=list');
    exit;
  }
}
