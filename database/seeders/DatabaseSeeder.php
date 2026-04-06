<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipamento;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Equipamento::insert([
            [
                'nome'=>'Notebook Dell Latitude',
                'descricao'=>'Processador i5, 8GB RAM, Etiqueta #001',
                'status'=>'Disponível'
            ],
            [
                'nome'=>'Projetor Epson PowerLite',
                'descricao'=>'Cabo HDMI e Controle Remoto inclusos',
                'status'=>'Emprestado'
            ],
            [
                'nome'=>'Kit Arduino Uno R3',
                'descricao'=>'Acompanha protoboard e jumpers',
                'status'=>'Disponível'
            ],
            [
                'nome'=>'Osciloscópio Digital',
                'descricao'=>'Modelo 2 Canais 100MHz',
                'status'=>'Emprestado'
            ],
            [
                'nome'=>'Câmera Canon DSLR',
                'descricao'=>'Lente 50mm, Bateria extra',
                'status'=>'Disponível'
            ]
        ]);
    }
}