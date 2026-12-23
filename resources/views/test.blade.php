<!-- 2) Créer une vue avec le nom test.blade.php dans le dossier /resource/views qui contient un
lien hypertexte vers la vue Accueil ?-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>page Test</h1>
    <a href="{{ route('accueil') }}">Aller vers Accueil</a>
</body>
</html>