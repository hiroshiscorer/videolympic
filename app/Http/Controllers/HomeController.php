<?php

namespace App\Http\Controllers;

use App\Models\Atleta;
use App\Models\Evento;
use App\Models\Juego;
use App\Models\Pais;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        /* $standings = DB::table('atletas')
            ->select(DB::raw('atletas.id, nombre, integrantes, SUM(score) score, imagen, color, atletas.juego_id'))
            ->leftJoin('eventos', 'atletas.id', '=', 'eventos.atleta_id')
            ->groupBy('atletas.id')
            ->orderByDesc('score')
            ->orderBy('nombre')
            ->get();
        */
        $paises = Pais::all();
        $newPaises = $paises->map(function ($pais){
            $temp_atletas = Atleta::where('pais_id', $pais->id)->get();

            $temp_score = 0;
            foreach ($temp_atletas as $temp_atleta) {
                $eventos = Evento::where('atleta_id', $temp_atleta->id)->get();
                foreach ($eventos as $evento) {
                    $temp_score+=$evento->score;
                }
            }

            $pais['score'] = $temp_score;
            return $pais;
        });

        $newPaises = $newPaises->sortByDesc('score');
//        echo $newPaises;
//        die();

        return view('home', compact('newPaises'));
    }

    public function admin() {
        $atletas = Atleta::orderBy('nombre')->get();
        $juegos = Juego::orderBy('id')->get();
        $paises = Pais::all();
        return view('admin.index', compact('atletas', 'juegos', 'paises'));
    }
}
