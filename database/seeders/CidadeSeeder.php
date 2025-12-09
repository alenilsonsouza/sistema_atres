<?php

namespace Database\Seeders;

use App\Models\Cidade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CidadeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dados_mysql = (new Cidade())->cidades();

        $registros_formatados = [];

        // 1. Limpa a string de dados, removendo quebras de linha e espaços desnecessários.
        $dados_limpos = trim(preg_replace('/\s+/', ' ', $dados_mysql));

        // 2. Divide a string em registros individuais (cada um entre parênteses).
        // O regex busca por (..), seguido ou não por uma vírgula no final.
        preg_match_all('/\((.*?)\),?/', $dados_limpos, $matches);

        // Percorre cada correspondência de registro.
        foreach ($matches[1] as $registro) {
            // 3. Divide o registro pelos delimitadores de vírgula.
            // O array $colunas conterá os 4 valores originais.
            $colunas = array_map('trim', explode(',', $registro));

            // Remove as aspas simples dos valores de string (cidades).
            $coluna_nome = trim($colunas[1], " '");

            // O valor de 'uf' é o terceiro elemento (índice 2)
            $coluna_uf = (int)$colunas[2];
            /*if(isset($colunas[2])) {
                $coluna_uf = (int)$colunas[2];
            } else {
                $coluna_uf = '...';
            }*/

            // O primeiro e o último (índices 0 e 3) são descartados,
            // e os dois centrais (índices 1 e 2) são renomeados.
            $registros_formatados[] = [
                'nome' => $coluna_nome,
                // O valor 18 é o ID do estado (UF). Vou assumir que 'uf' 
                // representa esse identificador numérico.
                'uf'   => $coluna_uf,
            ];
        }

        // O array $registros_formatados agora contém a estrutura que você precisa.

        // Imprime o resultado formatado em PHP (ideal para Debug ou para copiar para um Seeder)
        //echo "Array PHP para Laravel:\n";
        $novoArray = [];
        foreach ($registros_formatados as $k => $registro) {
            //echo "    ['nome' => '" . addslashes($registro['nome']) . "', 'uf' => " . $registro['uf'] . "],\n";

            $novoArray[$k] = ['nome' => addslashes($registro['nome']), 'uf' => $registro['uf']];
        }


        Cidade::insert($novoArray);

    }
    
}