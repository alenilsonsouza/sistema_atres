@component('components.layout', [
    'page' => $page,
])
    <div class="topo">
        <h2>{{ $title }}</h2>
        <a href="{{ url()->previous() }}" class="btn">Voltar</a>
    </div>
    <x-errors />
    <form action="{{ $action }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="inputItem column">
                <label for="tipo_cadastro">Tipo</label>
                <select name="tipo_cadastro" id="tipo_cadastro" required>
                    <option value="PF"
                        {{ old('tipo_cadastro') == 'PF' || (isset($item['tipo_cadastro']) && $item['tipo_cadastro'] == 'PF') ? 'selected' : '' }}>
                        PESSOA FÍSICA</option>
                    <option value="PJ"
                        {{ old('tipo_cadastro') == 'PJ' || (isset($item['tipo_cadastro']) && $item['tipo_cadastro'] == 'PJ') ? 'selected' : '' }}>
                        PESSOA JURÍDICA</option>
                </select>
            </div>
        </div>
        <div class="pessoaPF">
            <div class="form-grid">
                <div class="inputItem column">
                    <h3>Pessoa Física</h3>
                </div>
                <div class="inputItem">
                    <label for="nome">Nome</label>
                    <input type="text" name="nome" id="nome" value="{{ isset($item['tipo_cadastro']) && $item['tipo_cadastro'] == 'PF' ? $item['nome'] : old('nome') }}">
                </div>
                <div class="inputItem">
                    <label for="cpf">CPF</label>
                    <input type="text" name="cpf" id="cpf" value="{{ isset($item['tipo_cadastro']) && $item['tipo_cadastro'] == 'PF' ? $item['document'] : old('cpf')}}">
                </div>
                <div class="inputItem">
                    <label for="nascimento">Data de Nascimento</label>
                    <input type="date" name="nascimento" id="nascimento"
                        value="{{ $item['nascimento'] ?? old('nascimento') }}">
                </div>
            </div>
        </div>
        <div class="pessoaPJ">
            <div class="form-grid">
                <div class="inputItem column">
                    <h3>Pessoa Jurídica</h3>
                </div>
                <div class="inputItem">
                    <label for="razao_social">Razão Social</label>
                    <input type="text" name="razao_social" id="razao_social"
                        value="{{ $item['razao_social'] ?? old('razao_social') }}">
                </div>
                <div class="inputItem">
                    <label for="cnpj">CNPJ</label>
                    <input type="tel" name="cnpj" id="cnpj" value="{{ isset($item['tipo_cadastro']) && $item['tipo_cadastro'] == 'PJ' ? $item['document'] : old('cnpj') }}">
                </div>
                <div class="inputItem">
                    <label for="nome_fantasia">Nome Fantasia</label>
                    <input type="text" name="nome_fantasia" id="nome_fantasia"
                        value="{{ $item['nome_fantasia'] ?? old('nome_fantasia') }}">
                </div>
                <div class="inputItem">
                    <label for="inscr_estadual">Inscrição Estadual</label>
                    <input type="text" name="inscr_estadual" id="inscr_estadual"
                        value="{{ $item['inscr_estadual'] ?? old('inscr_estadual') }}">
                </div>
                <div class="inputItem">
                    <label for="data_abertura">Data da Abertura</label>
                    <input type="date" name="data_abertura" id="data_abertura"
                        value="{{ $item['data_abertura'] ?? old('data_abertura') }}">
                </div>
            </div>
        </div>
        <div class="form-grid">
            <div class="inputItem column">
                <h3>Configurações</h3>
            </div>
            <div class="inputItem">
                <label for="cob_correios">Cob. Correios</label>
                <select name="cob_correios" id="cob_correios">
                    <option value="0"
                        {{ old('cob_correios') == false || (isset($item) && $item['cob_correios'] == false) ? 'selected' : '' }}>
                        NÃO</option>
                    <option value="1"
                        {{ old('cob_correios') == true || (isset($item) && $item['cob_correios'] == true) ? 'selected' : '' }}>
                        SIM</option>
                </select>
            </div>
            <div class="inputItem">
                <label for="inadimplente">Inadimplemente?</label>
                <select name="inadimplente" id="inadimplente">
                    <option value="0"
                        {{ old('inadimplente') == false || (isset($item['inadimplente']) && $item['inadimplente'] == false) ? 'selected' : '' }}>
                        NÃO</option>
                    <option value="1"
                        {{ old('inadimplente') == true || (isset($item['inadimplente']) && $item['inadimplente'] == true) ? 'selected' : '' }}>
                        SIM</option>
                </select>
            </div>
        </div>
        <!-- Component Endereço -->
        @component('components.endereco', [
            'index' => 0,
            'estados' => $estados,
            'item' => $item['enderecos'][0] ?? '',
        ])
        @endcomponent


        @if (isset($item) && count($item['enderecos']) > 1)
            <div class="outrosEnderecos">
                @foreach ($item['enderecos'] as $k => $v)
                    @if ($k > 0)
                        <div class="enderecoContentBox">
                            @component('components.endereco', [
                                'index' => $k,
                                'estados' => $estados,
                                'item' => $v ?? '',
                            ])
                            @endcomponent
                            <a href="javascript:;" class="btn btn-alert link DeleteEndereco">🗑️</a>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="outrosEnderecos">
            </div>
        @endif

        <div class="btnAdd">
            <a href="javascript:;" class="btn link addEndereco">Adicionar Endereço</a>
        </div>

        <h3>Informações de Contato</h3>
        @component('components.telefone', [
            'index' => 0,
            'item' => $item['telefones'][0] ?? '',
        ])
        @endcomponent

        @if (isset($item) && count($item['telefones']) > 1)
            <div class="outrosTelefones">
                @foreach ($item['telefones'] as $k => $v)
                    @if ($k > 0)
                        <div class="telefoneContentBox">
                            @component('components.telefone', [
                                'index' => $k,
                                'item' => $v ?? '',
                            ])
                            @endcomponent
                            <a href="javascript:;" class="btn btn-alert link deleteTelefone">🗑️</a>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="outrosTelefones"></div>
        @endif


        <div class="btnAdd">
            <a href="javascript:;" class="btn link addTelefone">Adicionar Telefone</a>
        </div>

        @component('components.email', [
            'index' => 0,
            'item' => $item['emails'][0] ?? '',
        ])
        @endcomponent

        @if (isset($item) && count($item['emails']) > 1)
            <div class="outrosEmails">
                @foreach ($item['emails'] as $k => $v)
                    <div class="emailContentBox">
                        @if ($k > 0)
                            @component('components.email', [
                                'index' => $k,
                                'item' => $v ?? '',
                            ])
                            @endcomponent
                            <a href="javascript:;" class="btn btn-alert link deleteEmail">🗑️</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="outrosEmails"></div>
        @endif

        <div class="btnAdd">
            <a href="javascript:;" class="btn link addEmail">Adicionar E-mail</a>
        </div>

        <label for="anotacoes">Anotações</label>
        <textarea name="anotacoes" id="anotacoes">{{ $item['anotacoes'] ?? old('anotacoes') }}</textarea>

        <button type="submit" class="btn">Salvar</button>
    </form>
    <script src="https://unpkg.com/imask"></script>

    <script src="{{ asset('assets/js/cep.js') }}"></script>
    <script src="{{ asset('assets/js/cadastro.js') }}"></script>

@endcomponent
