<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class StarWarsController extends Controller
{
  private $baseUrl = 'https://swapi.dev/api/';

  public function index()
  {
    set_time_limit(120);

    $enrichedPeople = Cache::remember('swapi_enriched_people_v2', 3600, function () {

      $response = Http::timeout(10)->get($this->baseUrl . 'people/');

      if (!$response->successful()) {
        return [];
      }

      $people = $response->json()['results'];

      return collect($people)->take(3)->map(function ($person) {

        /* -----------------------------------
                 * NIVEL 2 → PLANETA
                 * NIVEL 3 → RESIDENTES DEL PLANETA
                 * -----------------------------------*/
        if (!empty($person['homeworld'])) {
          $person['homeworld_data'] = $this->fetchResource($person['homeworld']);

          if (!empty($person['homeworld_data']['residents'])) {
            $person['homeworld_data']['residents_data'] =
              collect($person['homeworld_data']['residents'])
              ->take(3)
              ->map(fn($url) => $this->fetchResource($url))
              ->filter()
              ->toArray();
          }
        }

        /* -----------------------------------
                 * NIVEL 2 → PELÍCULAS
                 * NIVEL 3 → PERSONAJES EN LA PELÍCULA
                 * -----------------------------------*/
        if (!empty($person['films'])) {
          $person['films_data'] =
            collect($person['films'])
            ->take(2)
            ->map(function ($filmUrl) {
              $film = $this->fetchResource($filmUrl);

              if ($film && !empty($film['characters'])) {
                $film['characters_data'] = collect($film['characters'])
                  ->take(3)
                  ->map(fn($url) => $this->fetchResource($url))
                  ->filter()
                  ->toArray();
              }
              return $film;
            })
            ->filter()
            ->toArray();
        }

        /* -----------------------------------
                 * NIVEL 2 → NAVES
                 * NIVEL 3 → DETALLES DE LA NAVE
                 * -----------------------------------*/
        if (!empty($person['starships'])) {
          $person['starships_data'] =
            collect($person['starships'])
            ->take(2)
            ->map(function ($url) {
              $ship = $this->fetchResource($url);

              if ($ship) {
                // Nivel 3 oficial: modelo y fabricante
                $ship['deep_specs'] = [
                  'model' => $ship['model'] ?? 'N/A',
                  'manufacturer' => $ship['manufacturer'] ?? 'N/A'
                ];
              }

              return $ship;
            })
            ->filter()
            ->toArray();
        }

        return $person;
      });
    });

    return view('starwars.index', compact('enrichedPeople'));
  }

  private function fetchResource($url)
  {
    if (empty($url)) return null;

    $cacheKey = 'swapi_' . md5($url);

    return Cache::remember($cacheKey, 86400, function () use ($url) {
      try {
        $response = Http::timeout(5)->get($url);
        return $response->successful() ? $response->json() : null;
      } catch (\Exception $e) {
        Log::error('SWAPI Error: ' . $e->getMessage());
        return null;
      }
    });
  }
}
