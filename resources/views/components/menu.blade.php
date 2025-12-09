<ul>
    @php
        /*
        MENU DASHBOARD FIXO NO TOP
        */
    @endphp
    <li>
        <a href="{{ route('home') }}" class="{{ $page == 'home' ? 'active' : '' }}">Página Inicial</a>
    </li>
    @php
    /*
    MENU ORGANIZADO EM ORDEM CRESCENTE NO ARQUIVO APP\SERVICES\MENU

    A CONFIGURAÇÃO DO MENU E FEITA NO ARQUIVO MENCINADO NO CAMINHO ACIMA
    
    */
        use App\Services\Menu;
        $menu = Menu::menu();
    @endphp
    @foreach ($menu as $k => $v)
        <li>
            <a href="{{ $v['route'] }}" class="{{ $page == $v['page'] ? 'active' : '' }}">{{ $v['title'] }}</a>
        </li>
    @endforeach
</ul>
