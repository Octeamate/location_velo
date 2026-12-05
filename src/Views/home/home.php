<h2>Bienvenue sur notre application de location de vélos !</h2>

<p>Découvrez notre catalogue de vélos et choisissez celui qui vous convient.</p>

<section class="catalogue">
    <h3>Nos vélos disponibles à la location</h3>

    <div class="liste-velos">
        <?php foreach ($bikes as $bike): ?>
            <article class="velo">
                <h4><?= htmlspecialchars($bike->getRegistrationNumber()) ?></h4>
                <?php if ($bike->getPhoto()): ?>
                    <img src="images/<?= htmlspecialchars($bike->getPhoto()) ?>" alt="Photo du vélo <?= htmlspecialchars($bike->getRegistrationNumber()) ?>">
                <?php endif; ?>
                <p>Disponibilité : <?= $bike->getAvailability() ? 'Disponible' : 'Indisponible' ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>