# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003556 |
| **Nom et prénom** | Rabezandrina Soary Mbolatiana Rahamefy |
| **Date** | 23/12/2026 et 27/12/2026 |
| **Durée réelle** | 4h15 |
| **Dépôt public** |  https://github.com/soaryyyyy/remise-a-niveau-ETU003556 |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | macOS, PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
- le SQL est mélangé au HTML dans chaque page
- les couleurs des états sont répétées dans plusieurs fichier
- la validation du formulaire est écrite directement dans la page

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 10h55 | 1 | observation de la requête, chemin_courant(), config et connexion unique |  |  |
| 16h10 | 2 | routes, routeur, index.php, actions provisoires, erreur() | erreur() appelée mais pas encore créée | ajout de erreur() dans router.php |
| 16h45 (reprise 20h45) | 3 | helpers, layout, migration des pages en actions + gabarits, retour d un prêt en POST | bouton de retour placé hors de la boucle des prêts ($pret pas encore défini), mauvais nom de gabarit dans vue() | formulaire de retour dans le foreach, nom du fichier de templates/ dans vue() |
| 14h30 | 4 | tests des 9 requêtes avec postman |  |  |
| 14h57 | 5 | base déplacée dans public, tests avec curl, base remise dans data |  |  |
| 22h00 | 6 | ajout message de confirmation apres pret oou retour |  |  |

### Questions posées par le TP

> Observation : la methode reste GET, l'url, le chemin et la requête changent ; le chemin s arrête avant le ?, seul `/equipements/3?q=cam `a une requete, c est toujours index.php qui est affiché

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant rtrim, /equipements et /equipements/ donnent deux chemins différents donc deux pages différentes (la 2e donne une erreur 404), après rtrim, le / de la fin est enlevé et les deux adresses donnent le même chemin /equipements. pour que seul ce qui est dans public soit visible depuis le navigateur afin que data soit pas telechargeable

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
> - comme une url peut avoir plusieurs parametres, `...` permet de separer ces parametres donc c surtout pour pouvoir mettre autant de parametre dans les urls pour ne pas avoir de code redondant, pour pouvoir lutiliser partout
> - on les distingue pour savoir l erreur precise 
> - on convertit les parametre en entier afin de nous assurer que la valeur est vraiment un  entier et comme c est fait dans le routeur, c est fait une seule fois pour toutes les actions

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : seul le fichier index. chaque page contenaait : le require de inc/db.php et l'appel à connecter(), la définition de $titre et $page, puis les require du header et du footer, le tabelau des couleur

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : ils ne doivent jamais être dans le dossier public.

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200, tableau de bord affiché | oui |
| `GET /equipements/` | 200, liste affichée (le / final est enlevé par rtrim) | oui |
| `GET /equipements/3?q=x` | 200, fiche du Raspberry Pi 4 (le ?q=x est ignoré) | oui |
| `GET /equipements/999` | 404, « Équipement introuvable » | oui |
| `GET /equipements/abc` | 404, « Page introuvable » (abc ne correspond pas à \d+) | oui |
| `POST /equipements` | 405, méthode non autorisée | oui |
| `GET /prets/3/retour` | 405, la route n existe qu en POST | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 1er essai : 302 vers /equipements/2 ; 2e essai : 409 « Ce prêt a déjà été rendu » | oui |
| `GET /index.php` | 404, « Page introuvable » | oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` → 200 OK, fichier de 20 480 octets envoyé (la base entière peut être téléchargée)
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois
- **Explication du risque** : tout fichier dans public est envoyé tel quel par le serveur ; si la base est dedans, n importe qui peut la télécharger
- **Règle d'architecture retenue** : ne pas mettre dans public la config, les mots de passe et la base
---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : quelques minutes, observation de la requête faite seule, j ai pas reuusi a ompleterles trous de chemin_courant() et j ai rien compris sur 1.3
- **Prompt envoyé** : trous de chemin_courant() consigne de la 1.3 
- **Réponse retenue (résumé)** : parse_url pour garder le chemin, rtrim pour enlever le / final, static $pdo + if pour avoir  qu une seule connexion
- **Réponse rejetée ou modifiée, avec la raison** : déplacer e() dans un helper. ce n'est pas encore demande
- **Vérification effectuée (documentation, test, relecture du code)** : /equipements et /equipements/ donnent le même chemin
- **Apprentissage (une phrase, avec vos mots)** : la variable static garde sa valeur entre deux appels de la fonction

### Échange n° 2

- **Partie / niveau** : Partie 5, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : quelques minutes, base déplacée dans public, curl sur /pret.sqlite renvoie 200 avec Content-Length: 20480 et un Warning « Binary output »
- **Prompt envoyé** : résultat de curl pour /pret.sqlite, demande d explication de la réponse
- **Réponse retenue (résumé)** : 200 + 20 480 octets = le serveur envoie le fichier de la base en entier ; le Warning montre que c est un fichier binaire (la vraie base SQLite), donc n importe qui peut la télécharger
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : tests de /src/db.php, /templates/layout.php et /data/pret.sqlite : 404 pour les trois
- **Apprentissage (une phrase, avec vos mots)** : tout ce qui est dans public peut être téléchargé

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Fatal error: Uncaught Error: Call to undefined function erreur() in /Users/soary/ITU/M1/remise-a-niveau-ETU003556/seance-03/src/router.php:24 | le routeur appelle erreur() mais la fonction n existe pas encore | ajout de erreur() dans src/router.php | vérifier que toutes les fonctions appelées existent avant de tester |
| Fatal error: Uncaught Error: Failed opening required '.../seance-03/templates/inc/db.php' in .../seance-03/templates/accueil.php:2 | il contenait l ancien code de la séance 2 avec require inc/db.php | ne garder que du html | ne mettre que du html, pas de require ni de SQL |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B
- **Démarche suivie** :  après le commit, le message est mis dans $_SESSION['message'] avant la redirection ; layout.php l affiche au début du main puis le supprime avec unset, donc il ne s affiche qu une seule fois. la session est nécessaire car la redirection crée une nouvelle requête et une variable normale serait perdue
- **Résultat** (captures dans `journal/seance-03/captures/`) : defi-B.png 
- **Limites constatées** : un seul message possible, il y a que les messages de succes

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
c un seul fichier qui recoit toutes les requetes, ca evite la repetition de code
**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**
pour que les fichiers sensibles ne soient pas envoyes
**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**
le chemin et ses parametres, on isole avec parse_url et on enleve le / a la fin
**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
404 indique que le chemin n existe pas et 405 que la methode n existe pas
**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
ils prennent le HTML du gabarit dans $contenu au lieu de l afficher, pour l insérer ensuite au milieu du layout
**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**
toutes les fonctions sont globales, et le SQL est écrit directement dans les actions avec la validation
---

## 9\. Bilan

- **Une notion maintenant claire** :  le point d entree unique
- **Une notion encore floue** :  la session php, mise en tampon
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  src/helpers.php, `extract($donnees);` dans vue()
- **Part du travail assistée par l'IA** (estimation en %) : 40% 
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. actions écrites comme fonctions globales 2\. requêtes SQL au milieu de la logique des actions 3\. code répété entre action_formulaire et action_enregistrer (requête des équipements disponibles, appel à vue)
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-03/` du dépôt public  
- [ ] Captures dans `journal/seance-03/captures/`  
- [ ] Sources placées dans `seance-03/`, commits poussés  
- [ ] Tag `seance-03` créé et poussé



