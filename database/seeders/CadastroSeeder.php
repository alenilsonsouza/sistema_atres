<?php

namespace Database\Seeders;

use App\Models\Cadastro;
use App\Models\Email;
use App\Models\Endereco;
use App\Models\Telefone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CadastroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $item = Cadastro::create([
            'nome' => 'João da Silva',
            'document' => '000.000.000-00',
            'nascimento' => '1985-11-15',
            'cob_correios' => 0,
            'inadimplente' => 0,
            'razao_social' => null,
            'nome_fantasia' => null,
            'inscr_estadual' => null,
            'data_abertura' => null,
            'tipo_cadastro' => 'PF',
            'anotacoes' => '',
            'fornecedor' => 0
        ]);

        Endereco::create([
            'cadastro_id' => $item->id,
            'cep' => '29100-000',
            'logradouro' => 'Rua da Conquista',
            'numero' => 25,
            'complemento' => 'Perto de alguma coisa',
            'bairro' => 'Nova Esperança',
            'cidade' => 'Vila da Nova',
            'estado' => 'ES',
            'tipo' => 'RESIDENCIAL',
        ]);

        Telefone::create([
            'cadastro_id' => $item->id,
            'telefone' => '27 99812-5006',
            'tipo' => 'FIXO'
        ]);

        Email::create([
            'cadastro_id' => $item->id,
            'nome' => 'email@email.com'
        ]);
    }
}
