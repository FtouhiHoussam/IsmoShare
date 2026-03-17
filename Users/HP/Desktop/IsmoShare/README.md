# IsmoShare 📚

**IsmoShare** est une plateforme de partage de ressources pédagogiques et de communication collaborative conçue pour les étudiants de l'ISMO. Elle permet l'échange de documents, la discussion via des forums et la gestion des notifications en temps réel.

---

## 🚀 Fonctionnalités Clés

- **Partage de Ressources** : Téléchargez et partagez des cours, exercices et examens (PDF, images, etc.).
- **Forums de Discussion** : Posez des questions, débattez de sujets académiques et obtenez de l'aide de vos camarades.
- **Système de Notifications** : Restez informé des nouvelles ressources, commentaires ou annonces importantes.
- **Gestion de Profil** : Personnalisez votre espace personnel et suivez vos activités.
- **Sécurité Avancée** : Authentification sécurisée avec hachage Argon2i et protection contre les injections SQL via PDO.

## 🛠️ Stack Technique

- **Langage** : PHP 8+
- **Base de données** : MySQL
- **Interface** : HTML5, Vanilla CSS, JavaScript
- **Sécurité** :
  - **Argon2i** pour le hachage des mots de passe.
  - **PDO** (PHP Data Objects) pour l'accès sécurisé aux données.
  - **Requêtes préparées** systématiques.

## 📦 Installation et Configuration

1. **Cloner le projet** :
   ```bash
   git clone [URL-DU-REPO]
   ```

2. **Configuration de la Base de Données** :
   - Importez le fichier `database script.sql` dans votre serveur MySQL (via phpMyAdmin ou ligne de commande).
   - Le nom de la base de données par défaut est `ismoshare_db`.

3. **Connexion DB** :
   - Modifiez le fichier `code-conexionAvecDB.php` pour ajuster vos identifiants de connexion (host, port, dbname, user, password).

4. **Lancement** :
   - Placez le dossier dans votre répertoire de serveur local (ex: `htdocs` pour XAMPP) et accédez-y via `localhost/IsmoShare/ISMOSHARE/page-conexion.php`.

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à ouvrir une *Issue* ou à soumettre une *Pull Request*.

---

*Développé avec ❤️ pour la communauté ISMO.*
