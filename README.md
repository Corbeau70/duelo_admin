# Duelo Admin

Interface d'administration privée de la plateforme de jeu **Duelo**.

Application **PHP / MySQL** indépendante de l'application joueurs : elle se connecte
à la **même base de données MySQL** que Duelo, avec des accès strictement contrôlés,
pour suivre l'activité, administrer les joueurs, les jeux et les bannières, et piloter
la comptabilité des Coins.

> Application en cours de construction. Le tableau de bord est opérationnel ;
> les modules de gestion (joueurs, jeux, bannières, transactions, comptabilité)
> seront ajoutés progressivement.

---

## Prérequis

- **PHP 8.1+** avec les extensions `pdo_mysql`, `session`, `json`.
- **MySQL 5.7+ / MariaDB 10.3+** (la base `duelo` existante).
- Serveur web **Apache** (fichiers `.htaccess` fournis) — ou Nginx avec une configuration équivalente.

## Installation

1. Déposez les fichiers sur votre hébergement. **Le dossier racine web (DocumentRoot)
   doit pointer sur le dossier `public/`.**

   ```
   /votre-hebergement/
     ├── public/        ← DocumentRoot (index.php, assets, uploads)
     ├── config/        ← hors web (protégé par .htaccess)
     ├── src/           ← hors web
     ├── views/         ← hors web
     ├── migrations/    ← hors web
     └── storage/       ← hors web (logs)
   ```

2. Créez un fichier de configuration local (ignoré par git) :

   ```bash
   cp config/database.local.php.example config/database.local.php
   ```

   Puis renseignez vos identifiants MySQL dans `config/database.local.php`.
   Vous pouvez aussi utiliser les variables d'environnement
   `DUEL_DB_HOST`, `DUEL_DB_PORT`, `DUEL_DB_NAME`, `DUEL_DB_USER`, `DUEL_DB_PASS`.

3. Exécutez les migrations (à faire **une seule fois**, avec un compte MySQL
   administrateur) :

   ```bash
   mysql -u root -p duelo < migrations/001_admin_users.sql
   mysql -u root -p duelo < migrations/002_admin_activity_log.sql
   ```

   La migration `003_admin_db_user.sql` est **optionnelle** : elle crée un compte
   MySQL dédié avec des privilèges limités (principe du moindre privilège).
   Relisez-la et adaptez-la avant exécution.

4. Créez le premier administrateur :

   ```bash
   php scripts/create_admin.php
   ```

5. Ouvrez `https://votre-domaine/` (ou `http://votre-domaine/public/`) et connectez-vous
   avec le compte administrateur créé.

## Configuration

Le fichier `config/config.php` centralise les paramètres :

| Clé | Description |
| --- | --- |
| `app_name` | Nom affiché de l'application. |
| `app_env` | `production` (erreurs masquées) ou `development` (erreurs affichées). |
| `timezone` | Fuseau horaire pour les filtres de période (défaut `Africa/Douala`). |
| `coins_per_fcf` | Conversion Coins ↔ FCFA. Confirmé : **17 Coins = 1 FCFA**. |
| `coins_per_fcf_withdraw` | Taux de conversion aux retraits. **`null`** tant que non vérifié (table `withdrawals` vide dans la base fournie). |
| `online_last_seen_minutes` | Fenêtre pour considérer un joueur « en ligne » (défaut 5 min). |

## Architecture

```
public/            Point d'entrée web (index.php = front controller)
  assets/          CSS3, JS, Chart.js (vendorisé en local)
  uploads/         Images uploadées (bannières) — exécution PHP désactivée
config/            Configuration (database, config) — hors web
src/
  Core/            bootstrap, base de données (PDO), auth, CSRF, helpers, vues
  Models/          (à venir) modèles métier
  Services/        StatsService (agrégats du tableau de bord)
  Controllers/     AuthController, DashboardController
views/             Templates PHP (layout, connexion, tableau de bord)
migrations/        Migrations SQL proposées (non exécutées automatiquement)
scripts/           Scripts CLI (création du premier admin)
storage/logs/      Journal (à activer avec le module de journal d'activité)
```

**Routage** : toutes les pages passent par `public/index.php?r=<route>`
(ex. `index.php?r=dashboard`). Aucun besoin de réécriture d'URL.

## Sécurité

- **Requêtes préparées PDO** partout (`PDO::ATTR_EMULATE_PREPARES = false`).
- **Protection XSS** : échappement `htmlspecialchars` systématique via `e()`.
- **Protection CSRF** : jetons sur la connexion et la déconnexion (et les futures actions sensibles).
- **Sessions admin dédiées** : table `admin_users` distincte des joueurs, cookies `HttpOnly`/`SameSite`,
  régénération d'identifiant de session à la connexion.
- **Moindre privilège** : migration optionnelle pour un compte MySQL en lecture + écritures ciblées.
- **Uploads protégés** : exécution PHP désactivée dans `public/uploads/`.
- **En-têtes de sécurité** : `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`.
- Les dossiers `config/`, `src/`, `views/`, `migrations/`, `storage/` sont bloqués par `.htaccess`.

## Fonctionnalités

### Opérationnel
- **Connexion administrateur** sécurisée (session dédiée, CSRF).
- **Tableau de bord** :
  - cartes joueurs (total, actifs, suspendus, email vérifié, en ligne, nouveaux aujourd'hui/semaine/mois) ;
  - cartes parties (total, en cours, terminées, annulées) ;
  - cartes économie (transactions en attente/échouées, frais, Coins en circulation) ;
  - cartes d'activité sur la période (inscrits, parties, dépôts/retraits FCFA, Coins) ;
  - filtres de période : aujourd'hui, 7 jours, 30 jours, ce mois, période personnalisée ;
  - graphiques (dépôts par jour, résultats des parties, circulation des Coins) ;
  - tableaux (jeux les plus joués, files d'attente populaires).
- **Thème clair / sombre**, interface responsive.

### À venir (planifiés)
- Gestion des joueurs (recherche, profil, suspension/réactivation, journal).
- Gestion des jeux (activation via `games.status`).
- Gestion des bannières du carousel (CRUD sur la table `banners`, aperçu).
- Suivi des transactions et des parties.
- Module comptabilité Coins / rentabilité théorique.
- Saisons, files d'attente, incidents, journal d'activité admin.

## Base de données

L'application exploite la structure existante de la base `duelo` **sans la modifier**.
Tables utilisées par le tableau de bord : `users`, `matches`, `match_players`, `games`,
`queues`, `payments`, `withdrawals`, `wallets`, `wallet_transactions`.

Seules de **nouvelles tables** sont proposées (migrations 001/002) pour les comptes
administrateurs et le journal d'activité — elles ne touchent pas aux tables de l'application.

## Limites et points d'attention

- **Taux de retrait** : non identifiable dans la base fournie (table `withdrawals` vide).
  Le champ `coins_per_fcf_withdraw` reste `null` ; à renseigner après vérification dans
  le code de l'application principale. Aucun indicateur de rentabilité n'invente ce taux.
- **« En ligne »** : estimé via `last_seen_at` (fenêtre configurable), pas une connexion temps réel.
- **Bénéfices** : les Coins non retirés ne sont **pas** considérés comme un bénéfice acquis.
  Les indicateurs distingueront encaissé / en circulation / convertible / théorique.
- Chart.js est **vendorisé en local** (`public/assets/js/vendor/`) : aucune dépendance CDN.
- Non testé sur un serveur MySQL réel dans l'environnement de développement ;
  validez les requêtes sur votre base avant mise en production.

## Crédits

Identité visuelle inspirée du template **DropX Admin** by
[DataDropX](https://datadropx.net) (couleurs, layout, icônes). Aucune ligne de code du
template n'est réutilisée : l'application est écrite from scratch en PHP.
Graphiques : [Chart.js](https://www.chartjs.org/) (MIT).
