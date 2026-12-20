<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    /**
     * Lee las películas del fichero JSON
     */
    public static function readFilms(): array
    {
        $films = Storage::json('/public/films.json');
        return $films ?? [];
    }

    /**
     * Películas anteriores a un año (por defecto 2000)
     */
    public function listOldFilms($year = null)
    {
        $old_films = [];
        if (is_null($year)) {
            $year = 2000;
        }

        $title = "Listado de pelis antiguas (antes de $year)";
        $films = self::readFilms();

        foreach ($films as $film) {
            if ($film['year'] < $year) {
                $old_films[] = $film;
            }
        }

        return view('films.list', ['films' => $old_films, 'title' => $title]);
    }

    /**
     * Películas posteriores a un año (por defecto 2000)
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year)) {
            $year = 2000;
        }

        $title = "Listado de pelis nuevas (después de $year)";
        $films = self::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year) {
                $new_films[] = $film;
            }
        }

        return view('films.list', ['films' => $new_films, 'title' => $title]);
    }

    /**
     * Todas las películas, con filtro opcional por año y/o género
     */
    public function listFilms($year = null, $genre = null)
    {
        $films_filtered = [];
        $title = "Listado de todas las pelis";
        $films = self::readFilms();

        if (is_null($year) && is_null($genre)) {
            return view('films.list', ['films' => $films, 'title' => $title]);
        }

        foreach ($films as $film) {
            if (!is_null($year) && is_null($genre) && $film['year'] == $year) {
                $title = "Listado de pelis filtrado por año";
                $films_filtered[] = $film;
            } elseif (is_null($year) && !is_null($genre) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de pelis filtrado por género";
                $films_filtered[] = $film;
            } elseif (!is_null($year) && !is_null($genre) && $film['year'] == $year && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de pelis filtrado por año y género";
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ['films' => $films_filtered, 'title' => $title]);
    }

    /**
     * Películas de un año concreto
     */
    public function listFilmsByYear($year = null)
    {
        $films_filtered = [];
        $title = "Listado de pelis por año";
        $films = self::readFilms();

        if (is_null($year)) {
            return view('films.list', ['films' => $films, 'title' => $title]);
        }

        foreach ($films as $film) {
            if ($film['year'] == $year) {
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ['films' => $films_filtered, 'title' => "$title ($year)"]);
    }

    /**
     * Películas de un género concreto
     */
    public function listFilmsByGenre($genre = null)
    {
        $films_filtered = [];
        $title = "Listado de pelis por género";
        $films = self::readFilms();

        if (is_null($genre)) {
            return view('films.list', ['films' => $films, 'title' => $title]);
        }

        foreach ($films as $film) {
            if (strtolower($film['genre']) == strtolower($genre)) {
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ['films' => $films_filtered, 'title' => "$title ($genre)"]);
    }

    /**
     * Películas ordenadas por año (de más nueva a más antigua)
     */
    public function sortFilms()
    {
        $films = self::readFilms();

        usort($films, function ($a, $b) {
            return $b['year'] <=> $a['year'];
        });

        return view('films.list', ['films' => $films, 'title' => "Listado de pelis ordenadas por año"]);
    }

    /**
     * Número total de películas
     */
    public function countFilms()
    {
        $films = self::readFilms();

            return view('films.counter', ['total' => count($films), 'title' => "Número de películas"]);
    }

    /**
     * Crea una película nueva si no existe
     */
    public function createFilm(Request $request)
    {
        $name = $request->input('name');

        // Si ya existe → volver a welcome con error
        if ($this->isFilm($name)) {
            return redirect('/')
                ->withErrors('La película "' . $name . '" ya existe')
                ->withInput();
        }

        // Si no existe → añadirla al JSON
        $films = self::readFilms();
        $films[] = [
            'name'     => $name,
            'year'     => (int) $request->input('year'),
            'genre'    => $request->input('genre'),
            'country'  => $request->input('country'),
            'duration' => (int) $request->input('duration'),
            'img_url'  => $request->input('img_url'),
        ];

        Storage::put('/public/films.json', json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // Mostrar todas las películas
        return $this->listFilms();
    }

    /**
     * Devuelve true si la película ya existe, false si no
     */
    public function isFilm(string $name): bool
    {
        $films = self::readFilms();

        foreach ($films as $film) {
            if (strtolower(trim($film['name'])) === strtolower(trim($name))) {
                return true;
            }
        }

        return false;
    }
}