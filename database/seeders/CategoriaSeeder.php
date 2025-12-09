<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $item = Categoria::count();

        if($item == 0) {
            Categoria::create([
                'nome' => 'Caminhão',
                'valor' => 95,
                'tipo' => 'TAXA_ADMINISTRATIVA'
            ]);

            Categoria::create([
                'nome' => 'Rebocador',
                'valor' => 150,
                'tipo' => 'TAXA_ADMINISTRATIVA'
            ]);

            Categoria::create([
                'nome' => 'Semireboque',
                'valor' => 95,
                'tipo' => 'TAXA_ADMINISTRATIVA'
            ]);

            // taxa Assistencia 24h
            Categoria::create([
                'nome' => 'Elite truck',
                'valor' => 0,
                'tipo' => 'ASSISTENCIA_24H'
            ]);

            Categoria::create([
                'nome' => 'Associação 24H',
                'valor' => 121,
                'tipo' => 'ASSISTENCIA_24H'
            ]);
        }
    }
}
