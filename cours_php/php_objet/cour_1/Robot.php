<?php

class Robot
{
  private $nom;
  private $taille;
  private $couleur;

  public function __construct($name, $size, $color)
  {
    $this->nom = $name;
    $this->taille = $size;
    $this->couleur = $color;
  }


  public function sayHello()
  {
    echo "Salut je suis un robot";
  }

  public function calc($nbr1, $nbr2)
  {
    echo $nbr1 + $nbr2;
  }

  public function robotPresents()
  {
    echo "<p>Je suis un robot, mon nom est $this->nom</p>";
  }

  public function testReturn($nbr1, $nbr2)
  {
    return $nbr1 + $nbr2;
  }

  public function getNom()
  {
    return $this->nom;
  }

  public function setNom($nom)
  {
    $this->nom = $nom;
  }
}
