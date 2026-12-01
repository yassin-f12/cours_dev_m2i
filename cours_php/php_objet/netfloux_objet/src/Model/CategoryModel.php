<?php

declare(strict_types=1);

class CategoryModel extends Model
{
  protected string $table = "category";

  public function getAllCategories(): array | false | null
  {
    try {
      $request = $this->pdo->prepare(
        "SELECT *
        FROM category
        WHERE category_is_archived = 0
        ORDER BY cat_name ASC"
      );

      $request->execute();

      return $request->fetchAll();
    } catch (\PDOException $e) {
      return null;
    }
  }
}
