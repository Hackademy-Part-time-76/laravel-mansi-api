<x-app>
    <div class="container mt-5">
        <h3>Dettaglio Anime</h3>
        <ul class="list-group list-group-flush">
            @foreach ($detail['data'] as $element)
                <li class="list-group-item">
                    <a href="#">
                        <img style="height:10rem;" src="{{ $element['images']['jpg']['image_url'] }}" alt="">
                        {{ $element['title_english'] ?? $element['title'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

</x-app>
