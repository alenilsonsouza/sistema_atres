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


            @foreach ($inputs as $item)
                <div class="inputItem {{ $item['type'] == 'title' || $item['type'] == 'textarea' ? 'column' : '' }}">
                    @if (isset($item['id']))
                        <label for="{{ $item['id'] }}">{{ $item['title'] }}</label>
                    @endif
                    @switch($item['type'])
                        @case('textarea')
                            <textarea name="{{ $item['name'] }}" id="{{ $item['id'] }}" {{ $item['required'] ? 'required' : '' }}
                                placeholder="{{ $item['placeholder'] ?? '' }}" {{ $item['params'] ?? '' }}>{{ $item['value'] }}</textarea>
                        @break

                        @case('select')
                            <select name="{{ $item['name'] }}" id="{{ $item['id'] }}" {{ $item['required'] ? 'required' : '' }}
                                {{ $item['params'] ?? '' }}>
                                @if (isset($item['options']))
                                    @foreach ($item['options'] as $op)
                                        <option value="{{ $op['value'] }}"
                                            {{ $op['value'] == $item['value'] ? 'selected' : '' }}>
                                            {{ $op['legend'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                        @break

                        @case('image')
                            @if (!empty($item['value']))
                                <img src="{{ asset('storage/' . $item['value']) }}" alt="{{ $item['placeholder'] }}" width="100"
                                    {{ $item['params'] ?? '' }} />
                            @else
                                Sem imagem
                            @endif
                        @break

                        @case('title')
                            <h3>{{ $item['value'] }}</h3>
                        @break

                        @default
                            <input type="{{ $item['type'] }}" value="{{ $item['value'] }}"
                                placeholder="{{ $item['placeholder'] ?? '' }}" {{ $item['required'] ? 'required' : '' }}
                                name="{{ $item['name'] }}" id="{{ $item['id'] }}" {{ $item['params'] ?? '' }}>
                    @endswitch
                </div>
            @endforeach
        </div>
        <button type="submit" class="btn">Salvar</button>
    </form>
    <script src="{{ asset('assets/js/funcoes.js') }}"></script>
    <script src="{{ asset('assets/js/moeda.js') }}"></script>
    <script src="{{ asset('assets/js/contrato.js') }}"></script>
    <script src="https://unpkg.com/imask"></script>
    <script>
        // MÁSCARA QUANDO FOR FORMATO TELEFONE
        let inputsTel = document.querySelectorAll('input[type="tel"]');
        let placa = document.querySelector('#placa');
        let renavan = document.querySelector('#renavan');
        let ano_modelo = document.querySelector('#ano_modelo');
        let ano_fabricacao = document.querySelector('#ano_fabricacao');
        inputsTel.forEach(item => {
            let zipMask = IMask(item, {
                mask: '(00) 00000-0000',
            });
        });
        

        // Configurações de formato para placa de veículo
        if (placa) {
            IMask(placa, {
                mask: 'AAA BBBB',
                definitions: {
                    A: /[A-Za-z]/, // Personaliza 'A' para aceitar letras E números
                    B: /[A-Za-z0-9]/
                }
            });
        }
        if(renavan) {
            IMask(renavan, {
                mask: '00000000000',
                
            });
        }
        if(ano_fabricacao){
            IMask(ano_fabricacao, {
                mask: '0000',
                
            });

        }
        if(ano_modelo){
            IMask(ano_modelo, {
                mask: '0000',
                
            });

        }
    </script>
@endcomponent
