# Gestion des demandes de vérification des notes

Cette application locale permet à un élève de 6ᵉ AP ou de 3ᵉ AC de demander la vérification de ses notes, de suivre son dossier et d’imprimer une fiche récapitulative.

## Démarrer sur le poste actuel

1. Ouvrir **XAMPP Control Panel**.
2. Démarrer **Apache** et **MySQL**.
3. Ouvrir [http://localhost/gestion/](http://localhost/gestion/) dans le navigateur.

Le projet est déjà relié à Apache sur ce poste. Aucun fichier `.cmd` n’est nécessaire. Utiliser l’adresse ci-dessus même si le projet est ouvert dans VS Code. L’extension PHP Server de VS Code ne lit pas les règles Apache des fichiers `.htaccess`.

## Parcours de l’élève

1. **S’inscrire.** Saisir le nom et le prénom de l’élève, la CNI, le nom et le prénom du responsable, le téléphone et un mot de passe de six caractères minimum. Pour les essais, utiliser des données fictives.
2. **Conserver l’identifiant.** Après l’enregistrement, une fenêtre affiche un identifiant généré, par exemple `ELV-1A2B3C4D5E`. Le noter pour les prochaines connexions.
3. **Se connecter.** Utiliser cet identifiant et le mot de passe choisi à l’inscription.
4. **Déposer le dossier.** Depuis l’accueil, choisir le niveau et une à trois matières distinctes. Vérifier le niveau avant de valider, car il devient définitif après le premier dépôt.
5. **Consulter et imprimer.** Après confirmation, cliquer sur **OK** pour ouvrir la fiche. Elle indique la référence, l’état, les coordonnées d’identité de l’élève et du responsable, le niveau et les matières. Le bouton **Imprimer la fiche** ouvre la boîte de dialogue d’impression du navigateur.
6. **Modifier les matières.** Une fois le dossier enregistré, le lien de dépôt disparaît. Ouvrir **Consulter mon dossier**, puis **Modifier mes matières**. La référence reste identique.

Chaque compte possède au maximum un dossier. La rubrique **Mon profil** affiche sa référence, son état et un lien vers la fiche dès le premier dépôt. La session expire après 20 minutes sans activité sur les pages protégées.

| Niveau | Matières proposées |
|---|---|
| 6ᵉ AP | Langue arabe et Éducation islamique (une seule épreuve), Mathématiques, Langue française |
| 3ᵉ AC | Mathématiques, Français, Arabe, Histoire-géographie et éducation à la citoyenneté, Physique-chimie, SVT |

## Organisation du code

| Emplacement | Rôle |
|---|---|
| [index.php](index.php) | Redirige vers la page de connexion. |
| [frontend/](frontend/) | Contient les pages, les formulaires, la navigation et les styles. |
| [backend/](backend/) | Vérifie les données, gère les comptes et exécute les requêtes SQL. |
| [config/connexion.php](config/connexion.php) | Ouvre la connexion PDO avec les paramètres locaux de MySQL. |
| [config/session.php](config/session.php) | Contrôle les accès locaux, les envois de formulaires et la durée des sessions. |
| [database/](database/) | Contient les scripts d’installation et de mise à jour de la base. |
| [.htaccess](.htaccess) | Limite le site au poste local, désactive le listing des dossiers et définit la page d’entrée. |

### Où faire une modification ?

| Fonction | Interface | Traitement PHP |
|---|---|---|
| Inscription | [inscription.html](frontend/inscription.html) | [inscription.php](backend/inscription.php) |
| Connexion | [connexion.html](frontend/connexion.html) | [connexion.php](backend/connexion.php) |
| Accueil | [accueil.php](frontend/accueil.php) | [Lecture du dossier](backend/DossierEleve.php) |
| Profil | [profil.php](frontend/profil.php) | [profil.php](backend/profil.php) |
| Dépôt et modification | [DossierEleve.php](frontend/DossierEleve.php) | [DossierEleve.php](backend/DossierEleve.php) |
| Consultation et impression | [ConsulterDossier.php](frontend/ConsulterDossier.php) | [ConsulterDossier.php](backend/ConsulterDossier.php) |
| Déconnexion | [header.php](frontend/header.php) | [deconnexion.php](backend/deconnexion.php) |

Les pages connectées partagent [header.php](frontend/header.php), [footer.php](frontend/footer.php) et [espace.css](frontend/espace.css). Pour changer les matières par niveau, modifier la constante `EPREUVES` dans [backend/DossierEleve.php](backend/DossierEleve.php). Le formulaire et le serveur utilisent cette même liste.

## Base de données

La base `gestion_inscriptions` utilise trois tables.

| Table | Contenu | Relation |
|---|---|---|
| `inscriptions` | Identité de l’élève, CNI, responsable, téléphone et date d’inscription | Clé primaire `id` |
| `comptes` | Identifiant unique et empreinte du mot de passe | `inscription_id` référence `inscriptions.id` |
| `note` | Référence unique, niveau, matières, état et date de modification | `identifiant` référence `comptes.identifiant` |

L’identifiant de connexion commence par `ELV-`. La référence du dossier commence par `DOS-`, par exemple `DOS-000001`. Le dossier démarre à **En attente**. La base accepte aussi **En cours** et **Traité**. La version actuelle ne comporte pas encore d’interface de direction pour modifier cet état.

## Installer sur un nouveau poste Windows

Ces étapes concernent une nouvelle installation. Le démarrage quotidien est décrit en haut de cette page.

### 1. Préparer XAMPP

Installer XAMPP avec Apache, PHP 8, les extensions `pdo_mysql` et `mbstring`, et MariaDB. Les exemples supposent XAMPP dans `C:\xampp`, Apache sur le port 80 et MySQL sur le port 3306. Démarrer les deux services.

Copier les sources dans un dossier nommé `gestion`. Ne pas transférer `config/mysql.json` ni `config/sessions/`. Ces fichiers sont propres à chaque poste et exclus de Git.

### 2. Relier le dossier à Apache

Si le projet se trouve déjà dans `C:\xampp\htdocs\gestion`, passer à l’étape suivante. Sinon, ouvrir PowerShell **dans le dossier gestion** et créer une jonction uniquement si la destination est libre.

```powershell
New-Item -ItemType Junction -Path 'C:\xampp\htdocs\gestion' -Target (Get-Location).Path
```

Conserver le chemin web `/gestion/`, utilisé par le cookie de session. Vérifier que les fichiers `.htaccess` sont présents, notamment dans `config/` et `database/`. Apache doit refuser l’accès direct à ces deux dossiers.

### 3. Créer la base et le compte MySQL de l’application

Dans PowerShell, toujours depuis le dossier `gestion`, exécuter une fois le script d’installation.

```powershell
& 'C:\xampp\php\php.exe' .\database\installer.php
```

Le script [installer.php](database/installer.php) exécute [schema.sql](database/schema.sql), crée les tables `inscriptions` et `comptes`, puis configure l’utilisateur MySQL `gestion_inscription`. Il génère le fichier privé `config/mysql.json`. Si le compte administrateur MySQL diffère de la configuration XAMPP locale par défaut, renseigner les variables d’environnement `GESTION_ADMIN_USER` et `GESTION_ADMIN_PASSWORD` avant l’exécution.

### 4. Créer la table des dossiers

Dans [phpMyAdmin](http://localhost/phpmyadmin/), ouvrir l’onglet **SQL**, coller le contenu complet de [note.sql](database/note.sql) et cliquer sur **Exécuter**. La dernière instruction accorde à l’application les droits de lecture, de dépôt et de modification des dossiers.

Pour une ancienne base où la table `note` existe déjà sans les colonnes `reference_dossier` et `etat`, sauvegarder la base puis exécuter [ajouter_suivi.sql](database/ajouter_suivi.sql). Cette mise à jour est inutile pour une table créée avec la version actuelle de `note.sql`.

## Vérifier l’installation

- Créer un compte fictif et vérifier que la confirmation fournit un identifiant.
- Se connecter, sélectionner la 3ᵉ AC et cocher trois matières. Les autres cases doivent se désactiver.
- Enregistrer le dossier et vérifier que la fiche et le profil affichent la même référence.
- Modifier les matières et vérifier que le niveau reste verrouillé et la référence inchangée.
- Ouvrir l’aperçu d’impression et vérifier que les boutons et le menu sont masqués.
- Se déconnecter, puis ouvrir [Mon profil](http://localhost/gestion/frontend/profil.php). Le site doit rediriger vers la connexion.

## Dépannage

| Problème | Vérification |
|---|---|
| Page introuvable ou erreur 404 | Vérifier Apache et la destination de `C:\xampp\htdocs\gestion`. |
| Accès refusé ou formulaire non vérifié | Ouvrir le site depuis `http://localhost/gestion/` sur le poste XAMPP et actualiser le formulaire. |
| Connexion MySQL impossible | Vérifier le service MySQL, le port 3306 et la présence de `config/mysql.json`. |
| Dépôt ou consultation indisponible | Vérifier la table `note`, ses colonnes et les droits accordés par `note.sql`. |
| Retour à la connexion après authentification | Autoriser les cookies, conserver la même adresse locale et vérifier les droits d’écriture sur `config/sessions/`. |

**Confidentialité.** Ce projet est conçu pour des essais locaux. Ne pas publier les identifiants MySQL, les fichiers de session ni les données personnelles des familles.
