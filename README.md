# TP : Gestion de Routage

## 1. Créer un nouveau projet Laravel : TPRoutes

```bash
composer create-project laravel/laravel TPRoutes "^12.0"
```

## 2. Quels sont les fichiers qui contiennent le dossier Routes ?

- `web.php` : contient les routes web.
- `console.php` : contient les commandes console.

## 3. Quelles sont les catégories de routage utilisées par Laravel ?


- Le routage de base.
- Les routes nommées.
- Les paramètres de route.

## 4. Si on change dans le fichier `routes/web.php` l'ordre de la route sur la méthode `index` avec la route qui pointe sur la méthode `show`, quel sera le résultat du lien `http://127.0.0.1:8000/test` ?


Lorsque deux routes possèdent la même URL (`/test`) et la même méthode HTTP (`GET`), la dernière route déclarée est généralement celle qui sera utilisée.

- Si la route `index` est déclarée en dernier, le message affiché sera : `je suis le contrôleur TestController`.
- Si la route `show` est déclarée en dernier, la vue `accueil` sera affichée.