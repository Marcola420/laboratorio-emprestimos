<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    use HasFactory;

    // 🔹 Campos que podem ser preenchidos via create()
    protected $fillable = [
        'equipamento_id',
        'nome_requerente',
        'data_emprestimo',
        'data_devolucao',
    ];

    // 🔹 Se quiser, define relação com Equipamento
    public function equipamento()
    {
        return $this->belongsTo(Equipamento::class);
    }
}