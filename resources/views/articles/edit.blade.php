<x-app-layout>
    <x-slot name="header">

        <a class="  btn btn-primary mb-3" href="{{ route('articles') }}">Liste articles</a>

    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2>Modifier l’article</h2>
                    <form class="row g-3" method="POST" action="{{ route('articles.update', $article) }}">
                        @csrf
                        @method('PUT')
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">titre</span>
                            <input required type="text" name="titre" type="text" class="form-control"
                                placeholder="Titre" aria-label="Username" aria-describedby="basic-addon1"
                                value="{{ $article->titre }}">

                        </div>
                        <div class="input-group">
                            <span class="input-group-text">Contenu</span>
                            <textarea required name="contenu" id="contenu" class="form-control" aria-label="With textarea">{{ $article->contenu }}</textarea>
                        </div>

                        <button class="btn btn-warning">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        const textarea = document.getElementById('contenu');

        function autoResize() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        }

        textarea.addEventListener('input', autoResize);
        textarea.style.overflowY = 'hidden';
        textarea.style.resize = 'none';
        autoResize.call(textarea);
    </script>
</x-app-layout>
