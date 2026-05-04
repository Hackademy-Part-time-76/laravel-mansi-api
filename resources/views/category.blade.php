<x-app>
    <div class="container mt-5">
        <h3>Lista Dettaglio anime in Categoria</h3>
        <ul class="list-group list-group-flush">
            @foreach ($detail['data'] as $element)
                <li class="list-group-item">
                    <a href="{{ route('anime', ['id' => $element['mal_id']]) }}">
                        <img style="height:10rem;" src="{{ $element['images']['jpg']['image_url'] }}" alt="">
                        {{ $element['title_english'] ?? $element['title'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

</x-app>
