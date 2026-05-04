<x-app>
    <div class="container mt-5">
        <h3>Lista Categorie</h3>
        <ul class="list-group list-group-flush">
            @foreach ($genres['data'] as $genre)
                <li class="list-group-item">
                    <a href="{{ route('category', ['id' => $genre['mal_id']]) }}">{{ $genre['name'] }}</a>
                </li>
            @endforeach
        </ul>
    </div>

</x-app>
