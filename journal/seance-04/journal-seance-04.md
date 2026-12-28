# Journal de la séance 4 : MVC fait maison

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003556 |
| **Nom et prénom** | Rabezandrina Soary Mbolatiana Rahamefy |
| **Date** | 28/12/2026 |
| **Durée réelle** | 4h45 |
| **Dépôt public** |  https://github.com/soaryyyyy/remise-a-niveau-ETU003556 |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 41621ad |
| **Système et version de PHP** | macOS, PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
- les fonctions globales deviennent des classes
- le SQL passe dans les modèles
- la reduction de repetition de code
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 16h00 | 1 | Completer les trous, creer les methodes dans equipement |  |  |
| 16h55 | 2 | chargeur automatique dans app/autoload.php, modifier index.php, tester avec essai.php |  |  |
| 20h35 | 3 | classes Request, Controller, Router, contrôleurs Accueil, Equipement, Pret, modèle Pret, nouvelles routes, suppression de src et templates |  |  |
| 22h25 | 4 | test avec base temporaire, fonction verifier, 10 vérifications | DB_FILE défini deux fois | ajout condition dans config |
| 23h05 | 5 | ajout condition 14 jours et test |  |  |
| 23h20 | 6 | defi B, ajout de methodes, route et vue | le nom dans la route et dans le contrôleur était différent | renommer |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : on appelle la méthode directement sur la classe, sans créer d objet. la connexion est statique pour qu il n y ai qu une seule connexion. `self::` = classe, `$this->` = l objet de la classe.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : quand on utilise une classe qui n est pas encore chargée : que le contenu n a pas encore ete lue .si ca ne correspond pas le fichier n est pas trouvé et on a une erreur « Class not found ».

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : erreur() est publique car le routeur l appelle hors de sa classe. regrouper la validation dans le modèle permet de la réutiliser et de la tester sans formulaire.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse :  les contrôleurs, les vues et le routeur, car ils dépendent de la requête HTTP

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : 1 seul fichier ( models pret), en séance 2 c était aussi 1 fichier dans formulaire mais la validation était mélangée avec le SQL et le HTML

---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies | 10 test, 10 ok | oui |
| `grep -rn "Database" app/Controllers app/Views` | aucun résultat | oui |
| `grep -rnE "echo\|<html\|<div" app/Models` | aucun résultat | oui |
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views` | aucun résultat | oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 200, 404, 405, 302 obtenus | oui |


---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :  un prêt ne peut pas dépasser 14 jours, modifié dans app/Models/Pret.php (valider) ajout test dans tests/modeles.php
- **Même modification dans la séance 2 : fichiers concernés** :  page formulaire mais la validation était mélangée avec le SQL et le HTML
- **Conclusion sur la séparation des responsabilités** : les règles sont à un seul endroit, on sait où modifier et on peut tester sans navigateur

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Mise en place, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  lecture du TP et de l arborescence
- **Prompt envoyé** :  aide moi a creer la nouvelle arborescence
- **Réponse retenue (résumé)** :  commandes pour copier seance-03 et créer les dossiers
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  ls -R seance-04
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2
- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas d'idée de départ pour le Router
- **Prompt envoyé** : je n ai aucune idee de comment faire router, donne-moi le squelette 
- **Réponse retenue (résumé)** : explication de router + squelette
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée** : test des routes dans le navigateur
- **Apprentissage** :  le router parcourt les routes, compare le chemin puis la méthode, et appelle le bon contrôleur, sinon il renvoie 404 ou 405.

### Échange n° 3
- **Partie / niveau** : Partie 4, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : fonction verifier() écrite avec l'affichage OK / ÉCHEC
- **Prompt envoyé** : c'est quoi $message dans verifier(bool $condition, string $message) ? relis si ma fonction est ok
- **Réponse retenue (résumé)** : $message décrit le test affiché, il faut compter les échecs avec global $echecs 
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée** : test
- **Apprentissag** : global permet de modifier dans une fonction une variable créée en dehors

### Échange n° 2

- **Partie / niveau** :  
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `Fatal error: Uncaught Error: Call to undefined method App\Controllers\PretController::retards()` (Router.php, ligne 27) | le nom dans la route et dans le contrôleur était différent | renommer la méthode en retards() | utiliser le même nom dans la route et le contrôleur |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B
- **Démarche suivie** :  creation de la methode retards dans models et controllers, ajout de la route et creation de la page
- **Résultat** (captures dans `journal/seance-04/captures/`) : retard.png 
- **Limites constatées** : pas de lien dans le menu

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**
- le modele : gère les données et la logique métier
- vue gere l affichage des donnees
- controller relit vue et modele

**2\. Deux règles de dépendance entre modèle, vue et contrôleur**
la vue ne communique pas directement avec la base de données et le modèle ne dépend pas de la vue.

**3\. Rôle du chargeur automatique et association d'une classe à un fichier**
lire le contenu d une classe pas encore utilisee
**4\. Pourquoi tester un modèle sans passer par le navigateur ?**
pour verifier si ca fonctionne meme sans interface

**5\. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**
static s'utilise directement dans la classe, instance a besoin d un objet Equipement::tous() et $router->traiter($request)
**6\. Deux limites de ce MVC fait maison** 
- moins de fonctionnalités qu'un framework 
- beaucoup de gestion manuelle du code et des erreurs.

---

## 9\. Bilan

- **Une notion maintenant claire** :  chargeur auto
- **Une notion encore floue** :  le routeur avec `new $classe()` et `$controleur->$fonction()`
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 40% 
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5\)** : 1. le chargeur automatique (Composer) 2. le routeur 3. la validation des formulaires
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-04/` du dépôt public  
- [ ] Captures dans `journal/seance-04/captures/`  
- [ ] Sources placées dans `seance-04/`, commits poussés  
- [ ] Tag `seance-04` créé et poussé