<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class Menu
{
    /**
     * ORDENA O A LISTA DE MENU ORDEM CRESCENTE PELA CHAVE
     */
    public static function menu(): array
    {

        $user = Auth::user();
        $menu = [
            'Associados' => [
                'title' => 'Associados',
                'route' => route('associado'),
                'page' => 'associados'
            ],
            'Cadastros Gerais' => [
                'title' => 'Cadastros Gerais',
                'route' => route('cadastrosgerais'),
                'page' => 'cadastros'
            ],
            'Contratos' => [
                'title' => 'Contratos',
                'route' => route('contrato'),
                'page' => 'contratos'
            ],
            'Fornecedores' => [
                'title' => 'Fornecedores',
                'route' => route('fornecedor'),
                'page' => 'fornecedores'
            ],
            'Processamento Bancário' => [
                'title' => 'Processamento Bancário',
                'route' => '',
                'page' => 'processamento'
            ],
            'Rateios' => [
                'title' => 'Rateios',
                'route' => '',
                'page' => 'rateios'
            ],
            'Receitas' => [
                'title' => 'Receitas',
                'route' => route('depesasreceitas',['tipo' => 'RECEITA']),
                'page' => 'receitas'
            ],
            'Despesas' => [
                'title' => 'Despesas',
                'route' => route('depesasreceitas',['tipo' => 'DESPESA']),
                'page' => 'despesas'
            ],
            'Relatorios' => [
                'title' => 'Relatórios',
                'route' => '',
                'page' => 'relatorios'
            ],
            'Sinistro' => [
                'title' => 'Sinistro',
                'route' => route('sinistro'),
                'page' => 'sinistro'
            ],
            'Veículos' => [
                'title' => 'Veículos',
                'route' => route('veiculo'),
                'page' => 'veiculos'
            ],
            'Configuracoes' => [
                'title' => 'Configurações',
                'route' => route('configuracoes'),
                'page' => 'configuracoes'
            ],
            'Usuários' => [
                'title' => 'Usuários',
                'route' => route('user'),
                'page' => 'usuarios'
            ],
            
        ];

        // ORDENA O ARRAY PELA CHAVE
        ksort($menu);

        // MENU APENAS PARA DESENVOLVEDORES LISTDA NO FINAL DO MENU
        if ($user->type == 'DEV') {
            $menu['Páginas de Acesso'] = [
                'title' => 'Páginas de Acesso (DEV)',
                'route' => route('acessopaginas'),
                'page' => 'acesso'
            ];
        }

        $menu['Sair'] = [
            'title' => 'Sair',
                'route' => route('logout'),
                'page' => 'acesso'
        ];
    

        return $menu;
    }
}
