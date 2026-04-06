<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\Emprestimo;
use Illuminate\Http\Request;

// 🔹 IMPORT ESSENCIAL
use App\Http\Controllers\Controller;

class EquipamentoController extends Controller
{
    public function index() {
        $equipamentos = Equipamento::all();
        return view('dashboard', compact('equipamentos'));
    }

    public function store(Request $request) {
        Equipamento::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'status' => 'Disponível'
        ]);
        return redirect()->back();
    }

    public function destroy($id) {
        Equipamento::destroy($id);
        return redirect()->back();
    }

    public function emprestar(Request $request, $id) {
        $equip = Equipamento::findOrFail($id);
        $equip->status = 'Emprestado';
        $equip->save();

        Emprestimo::create([
            'equipamento_id' => $id,
            'nome_requerente' => $request->nome,
            'data_emprestimo' => now(),
        ]);

        return redirect()->back();
    }

    public function devolver($id) {
        $equip = Equipamento::findOrFail($id);
        $equip->status = 'Disponível';
        $equip->save();

        $emprestimo = Emprestimo::where('equipamento_id', $id)
            ->latest()->first();
        if ($emprestimo) {
            $emprestimo->data_devolucao = now();
            $emprestimo->save();
        }

        return redirect()->back();
    }
}