<?php

namespace App\Http\Controllers;

use App\Models\Atleta;
use App\Models\Pais;
use Illuminate\Http\Request;

class PaisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.nuevo-pais');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $pais = new Pais;
        $pais->nombre = $request->nombre;
        $pais->imagen = $request->imagen;
        $pais->colora = substr($request->colora, 1);
        $pais->colorb = substr($request->colorb, 1);
        $pais->colorc = substr($request->colorc, 1);
        $pais->save();

        return redirect()
            ->route('nuevo-pais')
            ->with(['msg' => 'Éxito']);
    }

    /**
     * Display the specified resource.
     */
    public function show(pais $pais)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $pais)
    {
        $pais = Pais::find($pais);
        return view('admin.editar-pais', compact('pais'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $pais = Pais::find($request->id);
        $pais->nombre = $request->nombre;
        $pais->imagen = $request->imagen;
        $pais->colora = substr($request->colora, 1);
        $pais->colorb = substr($request->colorb, 1);
        $pais->colorc = substr($request->colorc, 1);
        $pais->save();

        return redirect()
            ->route('admin')
            ->with(['msg' => 'Éxito']);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $atletas = Atleta::where('pais_id', $request->id)->get();
        if (count($atletas)) {
            return redirect()
                ->route('admin')
                ->with(['msg' => 'El País no está vacío, elimine atletas.']);
        }
        $pais = Pais::find($request->id);
        $pais->delete();
        return redirect()
            ->route('admin')
            ->with(['msg' => 'Éxito']);

    }
}
