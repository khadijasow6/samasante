# SamaSanté

Application web de gestion des rendez-vous, des consultations et de la téléconsultation
du **SAMU Municipal de Dakar** (projet de mémoire).

## Fonctionnalités

- **Secrétaire** : patients, rendez-vous (urgences comprises), file d'attente, facturation (IPM / assurance), paiements.
- **Médecin** : agenda hebdomadaire, disponibilités et indisponibilités, consultations (sur place ou en vidéo), ordonnances imprimables, notifications.
- **Administrateur** : comptes du personnel, spécialités, catalogue des prestations et tarifs.
- Le patient n'a pas de compte : le personnel l'enregistre, et il reçoit les informations par WhatsApp.

## Technologies

Laravel 12, PHP 8.2, MySQL, Blade. Visioconférence via Jitsi Meet.

## Installation

Prérequis : PHP 8.2+, Composer, MySQL (par exemple avec XAMPP).

1. Cloner le dépôt puis ouvrir le dossier du projet.
2. Installer les dépendances : `composer install`
3. Copier le fichier d'environnement : `copy .env.example .env`
4. Générer la clé de l'application : `php artisan key:generate`
5. Créer une base de données MySQL nommée `samasante_db`.
6. Dans `.env`, renseigner la connexion à la base (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
7. Créer les tables et les données de démonstration : `php artisan migrate --seed`
8. Lancer l'application : `php artisan serve`, puis ouvrir http://127.0.0.1:8000

## Comptes de démonstration

| Rôle | Adresse e-mail |
|------|----------------|
| Administrateur | admin@samasante.sn |
| Secrétaire | secretaire@samasante.sn |
| Médecin | medecin@samasante.sn |

Les mots de passe de démonstration sont définis dans le seeder
(`database/seeders/SamaSanteSeeder.php`). Ils sont à changer avant toute utilisation réelle.

## Sécurité

Le fichier `.env` (mots de passe, clés) n'est jamais versionné et ne doit jamais être publié.

## Notes

- Les paiements Wave et Orange Money sont simulés dans cette version de démonstration.
- La part prise en charge par l'IPM ou l'assurance n'est pas suivie dans l'application.