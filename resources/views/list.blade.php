@component('components.layout', [
    'page' => $page,
])
    <div class="topo">
        <h2>{{ $title }}</h2>
        <div>
            <a href="{{ url()->previous() }}" class="btn">Voltar</a>
            @if ($bt != false)
                <a href="{{ $bt['link'] }}" class="btn">{{ $bt['legend'] }}</a>
            @endif
        </div>
    </div>
    <x-errors />
    <x-flash flash="{{ $flash }}" />
    @if (isset($subtitle))
        <p>{{ $subtitle }}</p>
    @endif
    @if(isset($filters))
    <x-filters :filters="$filters" />
    @endif
    {{-- Campos de pesquisa na listagem --}}
    <!--<div class="area-pesquisa">
        <form action="" method="get">
            <div class="inputs-search">
                <div class="input text">
                    <input type="text" name="search" placeholder="pesquise" value="{{ request('search') }}" autofocus>
                </div>
                <div class="input">
                    <button type="submit" class="btn">🔍</button>
                </div>
            </div>

        </form>
    </div>-->
    <div class="table">
        <table>
            <thead>
                <tr>
                    @foreach ($legends as $item)
                        <th>{!! $item !!}</th>
                    @endforeach
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @if (count($list) > 0)
                    @foreach ($list as $item)
                        <tr>
                            {{-- Renderiza os dados (ignorando 'btns') --}}
                            @foreach ($item as $key => $value)
                                @if ($key !== 'btns')
                                    <td>{!! $value !!}</td>
                                @endif
                            @endforeach

                            {{-- Coluna de ações --}}
                            <td>
                                <div class="btn-group">
                                    @if (count($item['btns']) > 0)
                                        @foreach ($item['btns'] as $btn)
                                            <a href="{{ $btn['link'] }}" class="btn"
                                                {{ isset($btn['blank']) ? 'target="_blank"' : '' }}
                                                onclick="{{ isset($btn['confirm']) ? "return confirm('" . $btn['confirm'] . "')" : '' }}"
                                                {{ isset($btn['download']) ? 'download="cartaz"' : '' }}>{!! $btn['legend'] !!}</a>
                                        @endforeach
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

    </div>
    <div class="paginacao">
        {{ $pagination->links('pagination::bootstrap-5') }}
    </div>
@endcomponent
