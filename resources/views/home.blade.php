@component('components.layout', ['page' => $page])
    <h1>{{ $title }}</h1>

    <div class="itemsMenu">
        @foreach ($items as $item)
            <a class="itemsMenu-item" href="{{ $item['route'] }}">
                <span>{{ $item['title'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="nesteMes">
        <h2>{{ $currentMonthTitle }}</h2>
        <div class="nesteMesItems">
            @foreach ($currentMonth as $value)
                <div class="nesteMes-item">
                    <span class="nesteMes-item-title">{{ $value['title'] }}</span>
                    <span class="nesteMes-item-value">{{ $value['total'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="vistoriaVencidas">
        <h2>Vistorias de 1 ano</h2>
        <div class="vistoriaVencidasItems">
            @foreach ($vistoriaVencidas as $value)
                <div class="vistoriaVencidas-item">
                    <span class="vistoriaVencidas-item-title">{{ $value['nome'] }}</span>
                    <span class="vistoriaVencidas-item-value">{{ $value['data_vistoria'] }}</span>
                    <span class="vistoriaVencidas-item-link"><a href="{{ route('veiculo.edit',['id' => $value['id']]) }}">Editar</a></span>
                </div>
            @endforeach
    </div>
@endcomponent
