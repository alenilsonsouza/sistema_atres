<?php

namespace App\Http\Controllers;

use App\Models\Cadastro;
use App\Models\Email;
use App\Models\Endereco;
use App\Models\Estado;
use App\Models\Telefone;
use App\Services\Flash;
use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    private function filters(Request $request)
    {

        $filters = [
            [
                'type' => 'text',
                'id' => 'nome',
                'name' => 'nome',
                'title' => 'Nome',
                'placeholder' => '',
                'required' => false,
                'value' => $item['nome'] ?? request('nome'),
            ],
            [
                'type' => 'text',
                'id' => 'razao_social',
                'name' => 'razao_social',
                'title' => 'Razão Social',
                'placeholder' => '',
                'required' => false,
                'value' => $item['razao_social'] ?? request('razao_social'),
            ],
        ];

        return $filters;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Cadastro::query();

        $allowedFilters = ['nome', 'razao_social'];

        foreach ($allowedFilters as $filter) {
            $query->when($request->filled($filter), function ($q) use ($request, $filter) {
                return $q->where($filter, 'LIKE', "%{$request->input($filter)}%");
            });
        }


        $items = $query->where('fornecedor', true)->paginate(50);

        $table = $this->table($items);

        return view('list', [
            'page' => 'fornecedores',
            'title' => 'Fornecedores',
            'legends' => $table['legends'],
            'list' => $table['list'],
            'pagination' => $items,
            'flash' => Flash::get(),
            'bt' => ['link' => route('fornecedor.create'), 'legend' => 'Adicionar Fornecedor'],
            'filters' => $this->filters($request)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $estados = Estado::all();

        return view('pessoaStore', [
            'page' => 'associados',
            'title' => 'Adicionar Fornecedor',
            'action' => route('fornecedor.store'),
            'estados' => $estados
            
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data =$this->PessoaRequest($request);
        $data['fornecedor'] = true;

        if($data['tipo_cadastro'] == 'PJ') {
            $data['document'] = $request->cnpj;
        } else {
            $data['document'] = $request->cpf;
        }

        $cadastro = Cadastro::create($data);

        $cadastro_id = $cadastro->id;

        // CADASRTO DOS ENDEREÇOS
        foreach($request->cep as $k => $v) {
            Endereco::create([
                'cadastro_id' => $cadastro_id,
                'cep' => $request->cep[$k],
                'logradouro' => $request->logradouro[$k],
                'numero' => $request->numero[$k],
                'complemento' => $request->complemento[$k],
                'bairro' => $request->bairro[$k],
                'cidade' => $request->cidade[$k],
                'estado' => $request->estado[$k],
                'tipo' => $request->tipo[$k],
            ]); 
        }

        // CADASTROS DOS TELEFONES
        foreach($request->telefone as $item) {
            Telefone::create([
                'cadastro_id' => $cadastro_id,
                'telefone' => $item,
                'tipo' => 'CELULAR'
            ]);
        }

        // CADASTROS DOS EMAILS
        foreach($request->email as $item) {
            Email::create([
                'cadastro_id' => $cadastro_id,
                'nome' => $item,
            ]);
        }

        return redirect()->route('fornecedor')->with('success', 'Fornecedor cadastrado com sucesso');   
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Cadastro::find($id);
        if (!$item) return redirect()->route('associado');

        $estados = Estado::all();

        //dd($item);

        return view('pessoaStore', [
            'page' => 'fornecedores',
            'title' => 'Editar Fornecedor - ' . $item->name,
            'action' => route('fornecedor.update', ['id' => $item->id]),
            'item' => $item,
            'estados' => $estados
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $this->PessoaRequest($request, 'update');

        $item = Cadastro::find($id);

        if (!$item) return redirect()->route("fornecedor")->with('erro', "Fornecedor não encontrado");
        
        //$data = $this->dataRequest($request);

        if($data['tipo_cadastro'] == 'PJ') {
            $data['document'] = $request->cnpj;
        } else {
            $data['document'] = $request->cpf;
        }

        $item->update($data);

        // UPDATE DE ENDEREÇOS
        foreach($request->cep as $k => $v) {
            $endereco = Endereco::find($request->endereco_id[$k]);
            if(!$endereco) $endereco = new Endereco();
            $endereco->cadastro_id = $item->id;
            $endereco->cep = $request->cep[$k];
            $endereco->logradouro = $request->logradouro[$k];
            $endereco->numero = $request->numero[$k];
            $endereco->complemento = $request->complemento[$k];
            $endereco->bairro = $request->bairro[$k];
            $endereco->cidade = $request->cidade[$k];
            $endereco->estado = $request->estado[$k];
            $endereco->tipo = $request->tipo[$k];
            $endereco->save();
        }

        // UPDATE DE TELEFONES
        foreach($request->telefone as $k => $v) {
            $tel = Telefone::find($request->telefone_id[$k]);
            if(!$tel) new Telefone();
            $tel->cadastro_id = $item->id;
            $tel->telefone = $v;
            $tel->tipo = "CELULAR";
            $tel->save();

        }

        // UPDATE DE EMAILS
        foreach($request->email as $k => $v) {
            $email = Email::find($request->email_id[$k]);
            if(!$email) new Email();
            $email->cadastro_id = $item->id;
            $email->nome = $v;
            $email->save();
        }

        return redirect()->route('fornecedor')->with('success', 'Fornecedor atualizado com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Cadastro::find($id);
        if ($item) {
            $item->delete();
        }

        return redirect()->route('fornecedor')->with('success', 'Fornecedor excluído com sucesso');
    }

    private function PessoaRequest(Request $request, $typeStore = NULL) {

        $rules = [];

        $rules['tipo_cadastro'] = 'required|in:PF,PJ';
        if($request->tipo_cadastro == "PF") {
            $rules['nome'] = 'required';
            if($typeStore == 'update') {
                $rules['cpf'] = 'required|min:14|max:14';
            } else {
                $rules['cpf'] = 'required|min:14|max:14|unique:cadastros,document';
            }
            $rules['nascimento'] = 'required|date';
        } else {
            $rules['razao_social'] = 'required';
            if($typeStore == 'update') {
                $rules['cnpj'] = 'required|min:18|max:18';
            } else {
                $rules['cnpj'] = 'required|min:18|max:18|unique:cadastros,document';
            }
            $rules['nome_fantasia'] = 'nullable';
            $rules['inscr_estadual'] = 'nullable';
            $rules['data_abertura'] = 'required|date';
        }

        $rules['cob_correios'] = 'required|boolean';
        $rules['inadimplente'] = 'required|boolean';
        $rules['anotacoes'] = 'nullable';

        $rules['cep'] = 'array|required|';
        $rules['cep.*'] = 'required|min:8|max:8|string';
        $rules['logradouro'] = 'array|required';
        $rules['logradouro.*'] = 'required|string';
        $rules['complemento'] = 'array|nullable';
        $rules['complemento.*'] = 'string|nullable';
        $rules['numero'] = 'array|nullable';
        $rules['bairro'] = 'array|required';
        $rules['cidade'] = 'array|required';
        $rules['estado'] = 'array|required';
        $rules['tipo'] = 'array|required';
        $rules['tipo.*'] = 'required|in:RESIDENCIAL,COMERCIAL';

        $rules['telefone'] = 'array|required';
        $rules['telefone.*'] = 'required';

        $rules['email'] = 'array|required';
        $rules['email.*'] = 'email|required';

        $message = [];
        if($request->tipo_cadastro == "PF") {
            $message['nome.required'] = 'O nome é obrigatório';
            $message['cpf.required'] = 'O CPF é obfigatório';
            $message['cpf.unique'] = 'O CPF informado já existe';
            $message['cpf.min'] = 'O CPF precisa ter 14 dígitos com as pontuações';
            $message['cpf.max'] = 'O CPF precisa ter 14 dígitos com as pontuações';
            $message['nascimento.required'] = 'O nascimento é obrigatório';
        } else {
            $message['razao_social.required'] = 'A Razão social é obrigatória';
            $message['cnpj.required'] = 'O CNPJ é obrigatório';
            $message['cnpj.unique'] = 'O CNPJ informado já existe';
            $message['cnpj.min'] = 'O CNPJ precisa ter 18 caracteres com as pontuações';
            $message['cnpj.max'] = 'O CNPJ precisa ter 18 caracteres com as pontuações';
            $message['data_abertura.required'] = 'A data de abertura é obrigatório';
            $message['data_abertura.date'] = 'A data de abertura precisa ser uma data válida';
        }

        $message['cob_correios.required'] = 'A escolha de cobrança dos correios é necessária';
        $message['inadimplente.required'] = 'A escolha de inadimplentes é necessária';

        $message['cep.required'] = 'É necessário pelo um CEP';
        $message['cep.*.required'] = 'Cada CEP é obrigatório';
        $message['bairro.*.required'] = 'Cada bairro deve ser preenchido';
        $message['cidade.*.required'] = 'Cada cidade deve ser preenchido';
        $message['estado.*.required'] = 'Cada estado deve ser preenchido';
        $message['tipo.*.required'] = 'Cada tipo deve ser preenchido';
        $message['tipo.*.in'] = 'O tipo deve ser RESIDENCIAL OU COMERCIAL';

        $message['telefone.*.required'] = 'Cada telefone deve ser preenchido';
        $message['email.*.required'] = 'Cada email deve ser preenchido';

        return $request->validate($rules, $message);

    }

    private function dataRequest(Request $request){

        // Pegas as informações conforme a escolha do tipo de cadastro de pessoa
        $data = [];

        if($request->tipo_cadastro == "PF") {
            $data['nome'] = $request->nome;
            $data['document'] = $request->cpf;
            $data['nascimento'] = $request->nascimento;
        } else {
            $data['razao_social'] = $request->razao_social;
            $data['nome'] = $request->razao_social;
            $data['document'] = $request->cnpj;
            $data['nome_fantasia'] = $request->nome_fantasia;
            $data['inscr_estadual'] = $request->inscr_estadual;
            $data['data_abertura'] = $request->data_abertura;
        }

        $data['cob_correios'] = ($request->cob_correios == "0"?false:true);
        $data['inadimplente'] = ($request->inadimplente == "0"?false:true);
        $data['tipo_cadastro'] = $request->tipo_cadastro;
        $data['anotacoes'] = $request->anotacoes;
        $data['forncedor'] = 0;

        return $data;
    }

    private function table($registers)
    {

        $legends = ['Nome', 'Documento', 'Tipo', 'Endereços', 'Telefones', 'E-mails', 'Inadimplente?'];
        $list = [];
        foreach ($registers as $k => $v) {

            $enderecos = '';
            foreach ($registers[$k]->enderecos as $item) {
                $enderecos .= $item->tipo . '<br>' . $item->logradouro . ', ' . $item->numero . ', ' . $item->complemento . '<br>' . $item->bairro . ', ' . $item->cidade . '-' . $item->estado . '-' . $item->cep . '<hr>';
            }

            $telefones = '';
            foreach ($registers[$k]->telefones as $item) {
                $telefones .= $item->tipo . ': ' . $item->telefone . '<hr>';
            }

            $emails = '';
            foreach ($registers[$k]->emails as $item) {
                $emails .= $item->nome . '<hr>';
            }

            $list[$k] = [
                'nome' => $v['nome'],
                'email' => $v['document'],
                'tipo_cadastro' => $v['tipo_cadastro'],
                'endereco' => $enderecos,
                'telefones' => $telefones,
                'emails' => $emails,
                'inadimplente' => ($v['inadimplente'] ? 'SIM' : 'NÃO'),
                'btns' => [
                    ['link' => route('fornecedor.edit', ['id' => $v['id']]), 'legend' => '✏️'],
                    ['link' => route('fornecedor.destroy', ['id' => $v['id']]), 'legend' => '🗑️', 'confirm' => 'Deseja relamente excluir?'],

                ]
            ];
        }

        return ['legends' => $legends, 'list' => $list];
    }
}
