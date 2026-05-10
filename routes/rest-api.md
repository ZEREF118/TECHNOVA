GET http://localhost:8080/users     users.index
  -SELECT*FROM users

GET http://localhost:8080/users/{id}     users.index
  -SELECT*FROM users WHERE id={id}

GET http://localhost:8080/users      users.create
    -VIEW FORM

POST http://localhost:8080/users     users.store
  -ISERT INTO users (name,email,pasword) values({name},{email},{password})

GET http://localhost:8080/users/{id}/edit     users.edit
  -SELECT*FROM users WHERE id={id}
   -VIEW FORM

PUT http://localhost:8080/users/{id}     users.update
  -UPDATE users set name={name},email={email},password={password} WHERE id={id}

PATCH http://localhost:8080/users/{id}     users.update
  -UPDATE users set email={email} WHERE id={id}
  
DELETE http://localhost:8080/users/{id}    users.destroy
  -DELETE FROM users where id={id}











# Documentation des Routes du Blog

Ce tableau répertorie toutes les routes nécessaires pour le blog technologique, couvrant à la fois les pages publiques et l'interface de gestion administrative.

| Méthode HTTP | URI | Action | Nom de la route | Description |
| :--- | :--- | :--- | :--- | :--- |
| **Routes Publiques** | | | | |
| GET | `/` | index | `home` | Affiche la page d'accueil avec une grille d'articles. |
| GET | `/categories/{category}` | category | `category.show` | Affiche les articles filtrés par une catégorie spécifique. |
| GET | `/posts/{id}` | show | `post.show` | Affiche le contenu complet d'un seul article de blog. |
| GET | `/about` | about | `about` | Informations sur le blog TechNova. |
| GET | `/contact` | contact | `contact` | Page du formulaire de contact. |
| POST | `/contact` | store | `contact.store` | Enregistre le contact envoyé. |
| **Routes Admin** | | | | |
| GET | `/admin` | admin.dashboard | `admin.dashboard` | Aperçu de l'administration avec les statistiques du blog. |
| GET | `/admin/posts` | admin.posts.index | `admin.posts.index` | Liste tous les articles avec les actions de gestion. |
| GET | `/admin/posts/create` | admin.posts.create | `admin.posts.create` | Formulaire pour créer un nouvel article. |
| GET | `/admin/posts/{id}/edit` | admin.posts.edit | `admin.posts.edit` | Formulaire pour modifier un article existant. |
| GET | `/admin/posts/{id}` | admin.posts.show | `admin.posts.show` | Prévisualiser un article dans le panneau d'administration. |
| POST | `/admin/posts` | admin.posts.store | `admin.posts.store` | Enregistrer un nouvel article dans la base de données. |
| PUT/PATCH | `/admin/posts/{id}` | admin.posts.update | `admin.posts.update` | Mettre à jour un article existant. |
| DELETE | `/admin/posts/{id}` | admin.posts.destroy | `admin.posts.destroy` | Supprimer un article de la base de données. |