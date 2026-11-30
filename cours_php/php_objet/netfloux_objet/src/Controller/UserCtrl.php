<?php

declare(strict_types=1);

class UserCtrl
{
  private string|null $msgError = null;
  private string|null $msgSuccess = null;
  private UserModel $userModel;

  public function __construct()
  {
    $this->userModel = new UserModel();
  }

  public function manage(): void
  {
    $action = filter_input(INPUT_GET, "action");

    if ($action === 'signin') {
      $this->showSignIn();
    } elseif ($action === 'signup') {
      $this->showSignUp();
    } elseif ($action === 'adduser') {
      $this->signUp();
    } else {
      header('Location: index.php');
      exit();
    }
  }

  private function showSignIn(): void
  {
    require_once 'src/view/signin.php';
  }
  private function showSignUp(): void
  {
    require_once 'src/view/signup.php';
  }
  private function signUp(): void
  {
    $email = filter_input(INPUT_POST, 'email');
    $pseudo = filter_input(INPUT_POST, 'pseudo');
    $password = filter_input(INPUT_POST, 'password');

    $email = is_string($email) ? trim($email) : '';
    $pseudo = is_string($pseudo) ? trim($pseudo) : '';
    $password = is_string($password) ? $password : '';

    if (empty($pseudo) || empty($email) || empty($password)) {
      $this->msgError = 'Veuillez remplir tous les champs';
    } else {
      $userEmail = $this->userModel->getUserByEmail($email);
      $userPseudo = $this->userModel->getUserByPseudo($pseudo);

      if ($userEmail === null || $userPseudo === null) {
        $this->msgError = "Impossible de verifier votre compte";
      } elseif ($userEmail || $userPseudo) {
        $this->msgError = "Un utilisateur existe déjà avec ce pseudo ou cet email";
      } else {
        $pswrd = password_hash($password, PASSWORD_DEFAULT);
      }
    }
  }
}
