 <x-app-layout>
     <x-slot name="header">

         <a class="  btn btn-primary mb-3" href="{{ route('articles.create') }}">Nouvel article</a>

     </x-slot>

     <div class="py-12">
         <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                 <div class="p-6 text-gray-900 dark:text-gray-100">
                     @foreach ($articles as $article)
                         <div class="card mb-1">
                             <h3 class="card-header h3">{{ $article->titre }}</h3>
                             <div class="card-body">
                                 <h5 class="card-title">Par <b>{{ $article->user->name }}</b> •
                                     {{ $article->created_at->diffForHumans() }}</h5>
                                 <p class="card-text  text-truncate">{{ $article->contenu }}</p>
                                 <a href="{{ route('articles.show', $article) }}" class="btn btn-primary">lire</a>
                             </div>
                         </div>
                     @endforeach
                 </div>
             </div>
         </div>
     </div>
 </x-app-layout>
