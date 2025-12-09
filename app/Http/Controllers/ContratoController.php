<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContratoRequest;
use App\Models\Cadastro;
use App\Models\Categoria;
use App\Models\Contrato;
use App\Models\ContratoImplemento;
use App\Models\Veiculo;
use App\Services\Cota;
use App\Services\Flash;
use App\Services\Moeda;
use App\Services\ValorConjunto;
use Exception;
use Illuminate\Http\Request;

class ContratoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Contrato::query();

        if ($query) $query->where('data_saida', 'LIKE', "%{$search}%");

        $items = $query->paginate(50);

        $table = $this->table($items);

        return view('list', [
            'page' => 'contratos',
            'title' => 'Contrato',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('contrato.create'), 'legend' => 'Adicionar']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {


        $cadastros = Cadastro::where('fornecedor', false)->count();
        $veiculo = Veiculo::count();

        if ($cadastros == 0 || $veiculo == 0) {
            return redirect()->back()->with('error', 'Ainda não há Associado ou veículo cadastrado para a realização do contrato.');
        }

        return view('store', [
            'page' => 'contratos',
            'title' => 'Adicionar Contrato',
            'action' => route('contrato.store'),
            'inputs' => $this->form()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContratoRequest $request)
    {  

        try {
            Contrato::create($request->validated());
            return redirect()->route('contrato')->with('success', 'Contrato adicionado!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Contrato não adicionado: ' . $e->getMessage())->withInput();
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Contrato::find($id);
        if (!$item) return redirect()->route('contrato')->with('erro', 'Contrato não encontrado');

        $nome = $item->cadastro->nome;
        $veiculo = $item->veiculo->placa;

        return view('store', [
            'page' => 'contratos',
            'title' => 'Editar Contrato - ' . $nome . ' - ' . $veiculo,
            'action' => route('contrato.update', ['id' => $item->id]),
            'inputs' => $this->form($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContratoRequest $request, string $id)
    {
        $item = Contrato::find($id);

        if (!$item) return redirect()->route("contrato")->with('erro', "Contrato não encontrado");

        try {
            $item->update($request->validated());
            return redirect()->route('contrato')->with('success', 'Contrato atualizado!');
        } catch (Exception  $e) {
            return redirect()->back()->with('error', 'Contrato não atualizado: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Contrato::find($id);
        if ($item) {
            $item->delete();
        }

        return redirect()->route('contrato')->with('success', 'Contrato excluído com sucesso');
    }

    private function table($registers)
    {

        $legends = ['Associado', 'Veículo', 'Valor Conjunto','Cotas','Valor da Adesão'];
        $list = [];
        foreach ($registers as $k => $v) {

            $implementos = ContratoImplemento::where('contrato_id', $v['id'])->count();

            $veiculo = $registers[$k]->veiculo->placa.'<br>'
            .$registers[$k]->veiculo->marca_model.'<br>'.
            Moeda::USDToBr($registers[$k]->veiculo->valor_venda,true).'<br>'.
            $registers[$k]->veiculo->categoria->nome;

            $list[$k] = [
                'cadastro_id' => $registers[$k]->cadastro->nome,
                'veiculo_id' => $veiculo,
                'valor_conjunto' => Moeda::USDToBr(ValorConjunto::pegarValorConjunto($v['id']), true),
                'cotas' => Cota::pegarCota(ValorConjunto::pegarValorConjunto($v['id'])),
                'valor_adesao' => Moeda::USDToBr($v['valor_adesao'], true),
                'btns' => [
                    ['link' => route('contratoimplemento', ['contrato_id' => $v['id']]), 'legend' => 'Implementos (' . $implementos . ')'],
                    ['link' => route('contrato.edit', ['id' => $v['id']]), 'legend' => '✏️'],
                    ['link' => route('contrato.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],
                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }

    private function form($id = NULL)
    {

        $item = Contrato::find($id);

        $cadastros = Cadastro::where('fornecedor', false)->orderBy('nome', 'asc')->get();
        $cadastroOptions = [
            ['legend' => '(Selecione)', 'value' => '']
        ];
        foreach ($cadastros as $k => $v) {
            $cadastroOptions[$k+1]['legend'] = $v['nome'];
            $cadastroOptions[$k+1]['value'] = $v['id'];
        }

        $veiculos = Veiculo::orderBy('placa', 'asc')->get();
        $veiculosOptions = [
            ['legend' => '(SELECIONE)', 'value' => '']
        ];
        foreach ($veiculos as $k => $v) {
            $veiculosOptions[$k+1]['legend'] = $v['placa'];
            $veiculosOptions[$k+1]['value'] = $v['id'];
        }

        

        $categoriaAssistencia = Categoria::where('tipo', 'ASSISTENCIA_24H')->get();
        $assistencia24h = [
            ['legend' => 'NÃO', 'value' => '']
        ];
        
        foreach ($categoriaAssistencia as $k => $v) {
            $assistencia24h[$k + 1]['legend'] = $v['nome'];
            $assistencia24h[$k + 1]['value'] = $v['id'];
        }

        //dd($assistencia24h);

        $categoriaRastreador = Categoria::where('tipo', 'RASTREADOR')->get();
        $rastreador[$k]['legend'] = 'NÃO';
        $rastreador[$k]['value'] = '';
        foreach ($categoriaRastreador as $k => $v) {
            $rastreador[$k + 1]['legend'] = $v['nome'];
            $rastreador[$k + 1]['value'] = $v['id'];
        }

        $categoriaPlanoOdonto = Categoria::where('tipo', 'PLANO_ODONTOLOGICO')->get();
        $planoOdonto[0]['legend'] = 'NÃO';
        $planoOdonto[0]['value'] = '';
        foreach ($categoriaPlanoOdonto as $k => $v) {
            $planoOdonto[$k + 1]['legend'] = $v['nome'];
            $planoOdonto[$k + 1]['value'] = $v['id'];
        }

        $categoriaPlanoSaude = Categoria::where('tipo', 'PLANO_SAUDE')->get();
        $planoSaude[0]['legend'] = 'NÃO';
        $planoSaude[0]['value'] = '';
        foreach ($categoriaPlanoSaude as $k => $v) {
            $planoSaude[$k + 1]['legend'] = $v['nome'];
            $planoSaude[$k + 1]['value'] = $v['id'];
        }

        $categoriaTelefonico = Categoria::where('tipo', 'PLANO_TELEFONICO')->get();
        $planoTelefonico[0]['legend'] = 'NÃO';
        $planoTelefonico[0]['value'] = '';
        foreach ($categoriaTelefonico as $k => $v) {
            $planoTelefonico[$k + 1]['legend'] = $v['nome'];
            $planoTelefonico[$k + 1]['value'] = $v['id'];
        }

        $categoriaSeguroDeVida = Categoria::where('tipo', 'SEGURO_VIDA')->get();
        $seguroVida[0]['legend'] = 'NÃO';
        $seguroVida[0]['value'] = '';
        foreach ($categoriaSeguroDeVida as $k => $v) {
            $seguroVida[$k + 1]['legend'] = $v['nome'];
            $seguroVida[$k + 1]['value'] = $v['id'];
        }

        $inputs = [
            [
                'type' => 'select',
                'id' => 'cadastro_id',
                'name' => 'cadastro_id',
                'title' => 'Associado',
                'placeholder' => '',
                'required' => true,
                'value' => $item['cadastro_id'] ?? old('cadastro_id'),
                'options' => $cadastroOptions
            ],
            [
                'type' => 'select',
                'id' => 'veiculo_id',
                'name' => 'veiculo_id',
                'title' => 'Veículo',
                'placeholder' => '',
                'required' => true,
                'value' => $item['veiculo_id'] ?? old('veiculo_id'),
                'options' => $veiculosOptions
            ],
            /*[
                'type' => 'text',
                'id' => 'valor_conjunto',
                'name' => 'valor_conjunto',
                'title' => 'Valor do Conjunto',
                'placeholder' => '',
                'required' => true,
                'value' => $item['valor_conjunto'] ?? old('valor_conjunto'),
                'params' => 'disabled'
            ],
            [
                'type' => 'number',
                'id' => 'cotas',
                'name' => 'cotas',
                'title' => 'Cotas do Conjunto',
                'placeholder' => '',
                'required' => true,
                'value' => $item['cotas'] ?? old('cotas'),
                'params' => 'readonly'
            ],*/
            [
                'type' => 'text',
                'id' => 'valor_adesao',
                'name' => 'valor_adesao',
                'title' => 'Valor Adesão',
                'placeholder' => '',
                'required' => true,
                'value' => $item['valor_adesao'] ?? old('valor_adesao')
            ],
            [
                'type' => 'select',
                'id' => 'cobrar_taxa_adm',
                'name' => 'cobrar_taxa_adm',
                'title' => 'Cobrar Taxa Adm',
                'placeholder' => '',
                'required' => true,
                'value' => $item['cobrar_taxa_adm'] ?? old('cobrar_taxa_adm'),
                'options' => [
                    ['legend' => 'SIM', 'value' => 1],
                    ['legend' => 'NÃO', 'value' => 0]
                ]
            ],
            [
                'type' => 'select',
                'id' => 'cobrar_tx_24h',
                'name' => 'cobrar_tx_24h',
                'title' => 'Assistência 24h',
                'placeholder' => '',
                'required' => false,
                'value' => $item['cobrar_tx_24h'] ?? old('cobrar_tx_24h'),
                'options' => $assistencia24h
            ],
            [
                'type' => 'select',
                'id' => 'cobrar_tx_rastreador',
                'name' => 'cobrar_tx_rastreador',
                'title' => 'Rastreador',
                'placeholder' => '',
                'required' => false,
                'value' => $item['cobrar_tx_rastreador'] ?? old('cobrar_tx_rastreador'),
                'options' => $rastreador
            ],
            [
                'type' => 'select',
                'id' => 'vlr_plano_odonto',
                'name' => 'vlr_plano_odonto',
                'title' => 'Plano Odonto',
                'placeholder' => '',
                'required' => false,
                'value' => $item['vlr_plano_odonto'] ?? old('vlr_plano_odonto'),
                'options' => $planoOdonto
            ],
            [
                'type' => 'select',
                'id' => 'vlr_plano_saude',
                'name' => 'vlr_plano_saude',
                'title' => 'Plano Saúde',
                'placeholder' => '',
                'required' => false,
                'value' => $item['vlr_plano_saude'] ?? old('vlr_plano_saude'),
                'options' => $planoSaude
            ],
            [
                'type' => 'select',
                'id' => 'vlr_plano_telefonico',
                'name' => 'vlr_plano_telefonico',
                'title' => 'Plano Telefone',
                'placeholder' => '',
                'required' => false,
                'value' => $item['vlr_plano_telefonico'] ?? old('vlr_plano_telefonico'),
                'options' => $planoTelefonico
            ],
            [
                'type' => 'select',
                'id' => 'valor_plano_seguro',
                'name' => 'valor_plano_seguro',
                'title' => 'Seguro de Vida',
                'placeholder' => '',
                'required' => false,
                'value' => $item['valor_plano_seguro'] ?? old('valor_plano_seguro'),
                'options' => $seguroVida
            ],
            [
                'type' => 'date',
                'id' => 'data_contrato',
                'name' => 'data_contrato',
                'title' => 'Data de Entrada',
                'placeholder' => '',
                'required' => true,
                'value' => $item['data_contrato'] ?? old('data_contrato'),
            ],
            [
                'type' => 'date',
                'id' => 'data_saida',
                'name' => 'data_saida',
                'title' => 'Data de Saída',
                'placeholder' => '',
                'required' => false,
                'value' => $item['data_saida'] ?? old('data_saida'),
            ],

        ];

        return $inputs;
    }
}
