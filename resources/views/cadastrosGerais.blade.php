@component('components.layout', ['page' => $page])
    <h1>{{ $title }}</h1>

    <div class="itemsMenu">
        @foreach($items as $item)
            <a class="itemsMenu-item" href="{{ $item['route'] }}">
                <span>{{ $item['title'] }}</span>
            </a>
        @endforeach
    </div>
    <script src="{{ asset('assets/js/cidades.js') }}"></script>
@endcomponent