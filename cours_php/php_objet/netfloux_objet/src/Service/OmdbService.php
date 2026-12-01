<?php

class OmdbService
{
  private string $apiKey;

  public function __construct()
  {
    $this->apiKey = "beaa0267";
  }

  public function search(string $title): array
  {
    $url = "http://www.omdbapi.com/?apikey=" . $this->apiKey . "&type=movie&s=" . urlencode($title);

    $json = file_get_contents($url);

    if ($json === false) {
      return [];
    }

    $data = json_decode($json, true);


    if (!is_array($data) || ($data["Response"] ?? 'False') === 'False') {
      return [];
    }

    return $data['Search'];
  }
}
