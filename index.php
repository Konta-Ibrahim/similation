<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Exemple de formulaire</title>
</head>

<body>
    <h1> je suis a la maison de moon oncle</h1>
    <?php
    // Vérification que le formulaire a été soumis
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Nettoyage et récupération des données
        $nom = htmlspecialchars(trim($_POST['nom']));
        $email = htmlspecialchars(trim($_POST['email']));

        // Validation simple
        if (!empty($nom) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<p style='color: green;'>Bonjour $nom, votre email ($email) a bien été reçu !</p>";
        } else {
            echo "<p style='color: red;'>Veuillez remplir tous les champs correctement.</p>";
        }
    }
    ?>

    <!-- Le formulaire pointe vers la page actuelle -->
    <form action="" method="POST">
        <label for="nom">Votre nom :</label>
        <input type="text" id="nom" name="nom" required>
        <br><br>

        <label for="email">Votre email :</label>
        <input type="email" id="email" name="email" required>
        <br><br>

        <button type="submit">Envoyer</button>
    </form>

</body>

</html>