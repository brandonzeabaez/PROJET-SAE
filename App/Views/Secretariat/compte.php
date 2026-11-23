<div class="panel">

    <aside class="panel-menu">
        <p><strong><?= htmlspecialchars($infos['nom_departement']) ?></strong></p>
        <nav>
            <ul>
                <li><a href="/articles">Articles</a></li>
                <li><a href="/secreteriat/ajouter">Ajouter un Article</a></li>
                <li><a href="/secreteriat/articles">Mes articles</a></li>
                <li><a href="/secreteriat/reservations">Mes réservations</a></li>
                <li><a href="/secreteriat/recues">Réservations reçues</a></li>
                <li><a href="/secreteriat" class="actif">Mon compte</a></li>
                <li><a href="/deconnexion">Déconnexion</a></li>
            </ul>
        </nav>
    </aside>

    <section class="panel-contenu">
        <h1>Mon Compte</h1>
        <p>Bienvenue, votre département est <?= htmlspecialchars($infos['nom_departement']) ?>.</p>
        <p>E-mail : <?= htmlspecialchars($infos['email_secretariat']) ?></p>
    </section>


</div>