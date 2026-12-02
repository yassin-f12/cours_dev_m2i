<?php

declare(strict_types=1);

class MovieModel extends Model
{
  protected string $table = "movie";

  public function addMovie(string $title, string $summary, int $year, int | null $minutes, string | null $picture, int | null $category, string $imdbId): bool
  {
    try {
      $request = $this->pdo->prepare(
        "INSERT INTO movie (
        title,
        summary,
        movie_year,
        movie_time,
        picture,
        id_category,
        imdb_id
      ) VALUES (?, ?, ?, ?, ?, ?, ?)"
      );

      return $request->execute([
        $title,
        $summary,
        $year,
        $minutes,
        $picture,
        $category,
        $imdbId
      ]);
    } catch (\PDOException $e) {
      return false;
    }
  }

  public function getAllMovies(
    string $search = '',
    string $category = '',
    string $year = '',
    string $status = '',
    string $sort = 'title_asc'
  ): array | null {
    try {
      $request = "
      SELECT movie.*, category.cat_name
      FROM movie
      LEFT JOIN category ON movie.id_category = category.id
      WHERE 1 = 1
    ";

      $params = [];

      if ($search !== '') {
        $request .= " AND movie.title LIKE ?";
        $params[] = "%$search%";
      }

      if (is_numeric($category) && $category > 0) {
        $request .= " AND movie.id_category = ?";
        $params[] = $category;
      }

      if (ctype_digit($year) && strlen($year) === 4) {
        $request .= " AND movie.movie_year = ?";
        $params[] = $year;
      }

      if (isset($_SESSION['user']) && in_array($status, ['0', '1'], true)) {
        $request .= " AND movie.is_watched = ?";
        $params[] = $status;
      }

      $sortOptions = [
        'title_asc' => 'movie.title ASC',
        'title_desc' => 'movie.title DESC',
        'year_desc' => 'movie.movie_year DESC',
        'year_asc' => 'movie.movie_year ASC',
        'duration_asc' => 'movie.movie_time ASC',
        'duration_desc' => 'movie.movie_time DESC'
      ];

      $orderBy = $sortOptions[$sort] ?? 'movie.title ASC';

      $request .= " ORDER BY " . $orderBy;

      $request = $this->pdo->prepare($request);
      $request->execute($params);

      return $request->fetchAll();
    } catch (\PDOException $e) {
      return null;
    }
  }

  public function getMovieById(int $id): array | null | false
  {
    try {
      $request = $this->pdo->prepare(
        "SELECT movie.*, category.cat_name
        FROM movie
        LEFT JOIN category ON movie.id_category = category.id
        WHERE movie.id = ? "
      );
      $request->execute([$id]);
      $result = $request->fetch();

      return $result;
    } catch (\PDOException $e) {
      return null;
    }
  }

  public function changeStatus(int $id): bool
  {
    try {
      $request = $this->pdo->prepare(
        "UPDATE movie
        SET is_watched = 1 - is_watched
        WHERE id = ?"
      );
      return $request->execute([$id]);
    } catch (\PDOException $e) {
      return false;
    }
  }

  public function changeRank(int $rank, int $id): bool
  {
    try {
      $request = $this->pdo->prepare(
        "UPDATE movie
        SET `rank` = ?
        WHERE id = ?"
      );
      $result = $request->execute([$rank, $id]);
      return $result;
    } catch (\PDOException $e) {
      return false;
    }
  }

  public function deleteMovie(int $id): bool
  {
    try {
      $request = $this->pdo->prepare(
        "DELETE FROM movie WHERE id = ?"
      );

      $request->execute([$id]);

      return $request->rowCount() > 0;
    } catch (\PDOException $e) {
      return false;
    }
  }

  public function movieExists(string $imdbId): bool
  {
    try {
      $request = $this->pdo->prepare(
        "SELECT COUNT(*)
      FROM movie
      WHERE imdb_id = ?"
      );

      $request->execute([$imdbId]);

      return (int) $request->fetchColumn() > 0;
    } catch (\PDOException $e) {
      return false;
    }
  }
}
