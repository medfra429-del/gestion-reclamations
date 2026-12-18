GESTION DES RECLAMATIONS - INSTALLATION

Prérequis :
- PHP 8.2 ou supérieur
- Composer
- MySQL (XAMPP conseillé)

Installation :
1. Décompressez le dossier.
2. Ouvrez un terminal dans le dossier du projet.
3. Exécutez : composer install
4. Copiez .env.example vers .env
5. Créez une base MySQL nommée : gestion_reclamations
6. Vérifiez les paramètres DB dans .env (XAMPP par défaut : utilisateur root, mot de passe vide).
7. Exécutez : php artisan key:generate
8. Exécutez : php artisan migrate --seed
9. Exécutez : php artisan serve
10. Ouvrez http://127.0.0.1:8000

Compte administrateur de démonstration :
Email : admin@demo.com
Mot de passe : Admin123!

Fonctionnalités :
- Inscription et connexion
- Tableau de bord et indicateurs
- Création, consultation, modification et suppression des réclamations
- Filtrage et recherche
- Statuts : Nouvelle, En cours, Résolue, Rejetée
- Espace administrateur pour changer les statuts et ajouter une note
- Notification enregistrée lors d'un changement de statut
- Gestion des utilisateurs et des rôles
- Statistiques
- Modification du profil

Sécurité / notes :
- Changez le mot de passe administrateur après la première connexion.
- Cette version est un projet de démonstration pédagogique ; avant un déploiement réel,
  ajoutez notamment vérification d'e-mail, limitation des tentatives, journal d'audit,
  tests automatisés, sauvegardes et configuration HTTPS.
- Les notifications sont stockées en base ; un écran dédié de consultation peut être ajouté.
