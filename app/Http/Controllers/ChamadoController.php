<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Http\Request;

class ChamadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    return view('index', [

        'tickets' => Chamado::latest()->get(),

        'abertos' => Chamado::where('status', 'aberto')->count(),

        'andamento' => Chamado::where('status', 'em_andamento')->count(),

        'resolvidos' => Chamado::where('status', 'resolvido')->count(),
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('chamado.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Chamado::create([
            'titulo' => $request->input('titulo'),
            'descricao' => $request->input('descricao'),
            'setor' => $request->input('setor'),
            'patrimonio' => $request->input('patrimonio'),
            'status' => 'aberto'
        ]);

        return redirect()->back()->with('success', 'Chamado criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Chamado $chamado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chamado $chamado)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chamado $chamado)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chamado $chamado)
    {
        //
    }
}
