 <x-app-layout>
     <x-slot name="header">

         <h1 class="display-5 mb-4">À propos de Blog Plus</h1>

     </x-slot>

     <div class="py-12">
         <div class="col-lg-8 mx-auto">
             <!-- About Section -->
             <div class="mb-5">

                 <p class="lead">
                     Bienvenue sur Blog Plus, une plateforme de blogging moderne et dynamique conçue pour les écrivains,
                     penseurs et
                     créateurs qui souhaitent partager leurs idées avec le monde.
                 </p>
             </div>

             <!-- Mission Section -->
             <div class="card mb-4">
                 <div class="card-body">
                     <h2 class="card-title">Notre Mission</h2>
                     <p class="card-text">
                         Chez Blog Plus, nous croyons au pouvoir des mots et des idées. Notre mission est de fournir une
                         plateforme simple,
                         mais puissante, où chacun peut s'exprimer librement et s'engager avec une communauté
                         de personnes partageant les mêmes idées. Nous nous engageons à rendre le blogging accessible à
                         tous.
                     </p>
                 </div>
             </div>

             <!-- Values Section -->
             <div class="row mb-5">
                 <div class="col-md-6 mb-3">
                     <div class="card h-100">
                         <div class="card-body">
                             <h5 class="card-title">
                                 <i class="bi bi-heart"></i> Voix Authentiques
                             </h5>
                             <p class="card-text">
                                 Nous célébrons les perspectives diverses et les voix authentiques. Chaque écrivain
                                 compte,
                                 et chaque histoire mérite d'être racontée.
                             </p>
                         </div>
                     </div>
                 </div>
                 <div class="col-md-6 mb-3">
                     <div class="card h-100">
                         <div class="card-body">
                             <h5 class="card-title">
                                 <i class="bi bi-people"></i> Communauté Centrée
                             </h5>
                             <p class="card-text">
                                 Grâce aux commentaires et discussions, nos utilisateurs créent des connexions
                                 significatives
                                 et s'engagent dans des conversations enrichissantes.
                             </p>
                         </div>
                     </div>
                 </div>
                 <div class="col-md-6 mb-3">
                     <div class="card h-100">
                         <div class="card-body">
                             <h5 class="card-title">
                                 <i class="bi bi-gear"></i> Convivial
                             </h5>
                             <p class="card-text">
                                 Outils simples mais puissants pour créer et gérer votre contenu. Aucune connaissance
                                 technique
                                 requise.
                             </p>
                         </div>
                     </div>
                 </div>
                 <div class="col-md-6 mb-3">
                     <div class="card h-100">
                         <div class="card-body">
                             <h5 class="card-title">
                                 <i class="bi bi-shield"></i> Confidentialité D'Abord
                             </h5>
                             <p class="card-text">
                                 Votre contenu et votre confidentialité nous sont importants. Nous nous engageons à
                                 garder
                                 vos données sûres et
                                 sécurisées.
                             </p>
                         </div>
                     </div>
                 </div>
             </div>

             <!-- Features Section -->
             <div class="card mb-4">
                 <div class="card-body">
                     <h2 class="card-title">Ce Que Nous Offrons</h2>
                     <ul class="list-group list-group-flush">
                         <li class="list-group-item">
                             <strong>Publication Facile :</strong> Créez et publiez des articles en minutes avec notre
                             éditeur intuitif.
                         </li>
                         <li class="list-group-item">
                             <strong>Commentaires Riches :</strong> Engagez-vous avec les lecteurs grâce à un système de
                             commentaires robuste.
                         </li>
                         <li class="list-group-item">
                             <strong>Profils Utilisateur :</strong> Construisez votre profil d'auteur et présentez tous
                             vos
                             articles.
                         </li>
                         <li class="list-group-item">
                             <strong>Découverte Communautaire :</strong> Trouvez et suivez des écrivains dans vos
                             domaines
                             d'intérêt.
                         </li>
                         <li class="list-group-item">
                             <strong>Tableau de Bord Simple :</strong> Gérez tout votre contenu à partir d'un seul
                             endroit
                             pratique.
                         </li>
                     </ul>
                 </div>
             </div>

             <!-- Call to Action -->
             <div class="alert alert-primary" role="alert">
                 <h4 class="alert-heading">Prêt à Partager Votre Histoire ?</h4>
                 <p>Rejoignez notre communauté croissante d'écrivains et de lecteurs aujourd'hui. Commencez à créer et
                     partager vos pensées avec
                     le monde !</p>
                 @auth
                     <a href="{{ route('articles.create') }}" class="btn btn-primary">Commencer à Écrire</a>
                 @else
                     <a href="{{ route('register') }}" class="btn btn-primary">S'inscrire Maintenant</a>
                     <a href="{{ route('login') }}" class="btn btn-outline-primary">Se Connecter</a>
                 @endauth
             </div>

             <!-- Contact Section -->
             <div class="card mt-5">
                 <div class="card-body">
                     <h2 class="card-title">Entrer en Contact</h2>
                     <p class="card-text">
                         Vous avez des questions ou des suggestions ? Nous aimerions vous entendre ! Contactez-nous à
                         <a href="mailto:hello@blogplus.com">hello@blogplus.com</a> ou connectez-vous via notre
                         <a href="https://github.com/bouaichiDev" target="_blank">GitHub</a>.
                     </p>
                 </div>
             </div>
         </div>
     </div>
 </x-app-layout>
