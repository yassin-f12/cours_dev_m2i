<?php

declare(strict_types=1);

class MovieModel extends Model
{
  protected $table = "movie";

  public function getAllMovies(): array | null
  {
    try {
      $request = $this->pdo->prepare(
        'SELECT movie.*, category.cat_name
        FROM movie
        INNER JOIN category ON movie.id_category = category.id'
      );
      $request->execute();

      $result = $request->fetchAll();

      return $result;
    } catch (Exception $e) {
      return null;
    }
  }
}
