
<h2>Connexion</h2>

<?php if ($error !== null): ?>
    <p class="erreur">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php if ($success !== null): ?>
    <p class="succes">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?>

<form method="POST" action="index.php?page=login">

    <div>
        <label for="login">Login :</label>
        <input type="number" id="login" name="login" required>
    </div>

    <div>
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>
    </div>

    <button type="submit">Se connecter</button>

</form>
