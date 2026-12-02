<?php

declare(strict_types=1);

class UserCtrl implements ControllerInterface
{
  private string | null $msgError = null;
  private string | null $msgSuccess = null;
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
    } elseif ($action === 'signuser') {
      $this->signIn();
    } elseif ($action === 'logout') {
      $_SESSION = [];
      session_destroy();
      header('Location: index.php');
      exit;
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
        $pswrdHash = password_hash($password, PASSWORD_DEFAULT);

        $userId = $this->userModel->addUser($pseudo, $email, $pswrdHash);

        if ($userId !== false) {
          $_SESSION['user'] = [
            'id' => $userId,
            'pseudo' => $pseudo,
            "user_is_admin" => 0,
          ];

          header('Location: index.php');
          exit;
        }

        $this->msgError = "Impossible d'ajouter l'utilisateur";
      }
    }

    require_once 'src/view/signup.php';
  }

  private function signIn(): void
  {
    $email = filter_input(INPUT_POST, 'email');
    $password = filter_input(INPUT_POST, 'password');

    $email = is_string($email) ? trim($email) : '';
    $password = is_string($password) ? $password : '';

    if (empty($email) || empty($password)) {
      $this->msgError = 'Veuillez remplir tous les champs';
    } else {
      $user = $this->userModel->getUserByEmail($email);

      if ($user === null) {
        $this->msgError = "Impossible de verifier votre compte";
      } elseif ($user === false) {
        $this->msgError = "Adresse email ou mot de passe incorrect";
      } elseif (!password_verify($password, $user['user_password'])) {
        $this->msgError = "Adresse email ou mot de passe incorrect";
      } else {
        session_regenerate_id(true);

        $_SESSION['user'] = [
          'id' => $user['id'],
          'pseudo' => $user['pseudo'],
          'user_is_admin' => (int) $user['user_is_admin'],
        ];

        header('Location: index.php');
        exit;
      }
    }

    require_once 'src/view/signin.php';
  }
}
