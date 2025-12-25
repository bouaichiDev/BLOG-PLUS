<x-app-layout>
    <x-slot name="header">
        <a class="  btn btn-primary mb-3" href="{{ route('articles') }}">Liste articles</a>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="card text-center">
                        <div class="card-header">
                            <h5 class="card-title">{{ $article->titre }}</h5>
                        </div>
                        <div class="card-body ">


                            <p class="card-text">{{ $article->contenu }}</p>

                            @can('update', $article)
                                <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Modifier</a>
                                <form method="POST" action="{{ route('articles.destroy', $article) }}"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger">Supprimer</button>
                                </form>
                            @endcan
                        </div>
                        <div class="card-footer text-muted">
                            Par <b>{{ $article->user->name }}</b> •
                            {{ $article->created_at->diffForHumans() }}
                        </div>
                    </div>


                    <hr>
                    <h3>Commentaires</h3>
                    <div class="list-group">
                        @foreach ($article->comments as $comment)
                            <a class="list-group-item list-group-item-action  mb-2" aria-current="true">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1">{{ $comment->user->name }}</h5>
                                    <small> {{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1">{{ $comment->contenu }}</p>
                                <small> </small>
                            </a>
                        @endforeach
                    </div>
                    <form class="row g-3" method="POST" action="{{ route('comments.store', $article) }}">
                        @csrf
                        <div class="input-group mt-2">

                            <textarea required name="contenu" class="form-control mt-2" aria-label="With textarea" placeholder="Votre commentaire"></textarea>

                        </div>

                        <button class="btn btn-primary">Commenter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
