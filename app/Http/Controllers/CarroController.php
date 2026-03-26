<?php

namespace App\Http\Controllers;

use App\Models\Carro;
use Illuminate\Http\Request;

class CarroController extends Controller
{
    public function index()
    {
        $carros = Carro::orderBy('id', 'desc')->get();
        return view('carros.index', compact('carros'));
    }

    public function create()
    {
        return view('carros.create');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'modelo' => 'required|string',
            'cor' => 'required|string',
            'valor' => 'required|numeric',
            'fabricante' => 'required|string',
            'anoFabricacao' => 'required|integer',
        ]);

        $carro = Carro::create([
            'modelo' => $validate['modelo'],
            'cor' => $validate['cor'],
            'valor' => $validate['valor'],
            'fabricante' => $validate['fabricante'],
            'anoFabricacao' => $validate['anoFabricacao']
        ]);

        try {
            $carro->save();
            $msg = "Carro salvo com sucesso!";
        } catch (\Exception $e) {
            $msg = "Erro ao salvar o carro: " . $e->getMessage();
        }

        return view('carros.create', compact('carro', 'msg'));
    }

    public function show($id)
    {
        $carro = Carro::findOrFail($id);
        return view('carros.show', compact('carro'));
    }

    public function edit($id)
    {
        $carro = Carro::findOrFail($id);
        return view('carros.edit', compact('carro'));
    }

    public function update(Request $request, $id)
    {
        $validate = $request->validate([
            'modelo' => 'required|string',
            'cor' => 'required|string',
            'valor' => 'required|numeric',
            'fabricante' => 'required|string',
            'anoFabricacao' => 'required|integer',
        ]);

        $carro = Carro::findOrFail($id);
        $carro->modelo = $validate['modelo'];
        $carro->cor = $validate['cor'];
        $carro->valor = $validate['valor'];
        $carro->fabricante = $validate['fabricante'];
        $carro->anoFabricacao = $validate['anoFabricacao'];

        try {
            $carro->save();
            $msg = "Carro atualizado com sucesso!";
        } catch (\Exception $e) {
            $msg = "Erro ao atualizar o carro: " . $e->getMessage();
        }

        return view('carros.edit', compact('carro', 'msg'));
    }

    public function destroy($id)
    {
        $carro = Carro::findOrFail($id);

        try {
            $msg = "Carro " . $carro->modelo . " id: " . $carro->id . " deletado com sucesso!";
            $carro->delete();
        } catch (\Exception $e) {
            $msg = "Erro ao deletar o carro: " . $e->getMessage();
        }

        return redirect()->route('carros')->with('msg', $msg);
    }
}
