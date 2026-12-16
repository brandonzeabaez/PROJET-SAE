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
        <?php if ($message !== '') : ?>
            <p role="status" class="alerte-succes"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <p>Bienvenue, votre département est <?= htmlspecialchars($infos['nom_departement'], ) ?>.</p>
        <p>E-mail : <?= htmlspecialchars($infos['email_secretariat']) ?></p>
        <form action="/secretariat" method="post">
            <label for="ville">Site</label>
            <select id="ville" name="ville">
                <option value="Aix-en-Provence">Aix-en-Provence</option>
                <option value="Marseille">Marseille</option>
                <option value="Arles">Arles</option>
            </select>
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </section>


</div>