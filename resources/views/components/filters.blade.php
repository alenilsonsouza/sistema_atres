
<div class="filtros">
    <h3>Filtro de Pesquisa</h3>
<form action="" method="get">
        <div class="form-grid">
            @foreach ($filters as $item)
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
        <button type="submit" class="btn btn-filter">🔎 Filtrar</button>
    </form>
</div>