<?php

declare(strict_types=1);

class UserModel extends Model
{

  protected string $table = "user";

  public function getUserByEmail(string $email): array | false | null
  {
    try {
      $request = $this->pdo->prepare('SELECT * FROM user WHERE user_email = ?');
      $request->execute([$email]);

      $result = $request->fetch();

      return $result;
    } catch (\PDOException $e) {
      return null;
    }
  }

  public function getUserByPseudo(string $pseudo): array | false | null
  {
    try {
      $request = $this->pdo->prepare('SELECT * FROM user WHERE pseudo = ?');
      $request->execute([$pseudo]);

      $result = $request->fetch();

      return $result;
    } catch (\PDOException $e) {
      return null;
    }
  }

  public function addUser(string $pseudo, string $email, string $password): string | false
  {
    try {
      $id = bin2hex(random_bytes(4));

      $request = $this->pdo->prepare("INSERT INTO user (id, pseudo, user_email, user_password) VALUES (?, ?, ?, ?)");
      $request->execute([$id, $pseudo, $email, $password]);
      return $id;
    } catch (\PDOException $e) {
      return false;
    }
  }
}
