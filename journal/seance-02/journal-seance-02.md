# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003556 |
| **Nom et prénom** | Rabezandrina Soary Mbolatiana Rahamefy |
| **Date** | 22/12/2026 |
| **Durée réelle** | 5h en 3 sessions |
| **Dépôt public** | https://github.com/soaryyyyy/remise-a-niveau-ETU003556 |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | voir tag seance-02 |
| **Système et version de PHP** | macOS, PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 10h02 | 1 | completer schema, init et inc, verification que data n est pas versionne | oublie des constantes PDO (ERRMODE, FETCH) | consultation Doc PHP : https://www.php.net/manual/fr/pdo.constants.php |
| 10h25 | 2 | liste.php, ajout des couleurs selon etat, message si liste vide |  badge mis sur le td | mettre dans un span |
| 14h10 | 3 | formulaire.php : liste des équipements disponibles depuis la base, présélection via ?equipement=, validation côté serveur, valeurs conservées en cas d'erreur, transaction INSERT + UPDATE, redirection vers liste.php | erreurs non affichées ($erreur au lieu de $erreurs[]) | ajout dans le tableau avec $erreurs[] = ...  |
| 15h50 | 4 |  équipement et historique lus en base | incoherence dans les param | reverification des param |
| 16h36 | 5 | creation de header.php et footer.php, titre et lien actif variables | code de liste copie en double dans les autres pages | un seul bloc php par page puis require header et footer |
| 19h50 | 6 | ajout recherche dans liste, injection, faille xss |  |  |
| 20h10 | 7 | défi D : tableau de bord sur index.php avec une seule requête GROUP BY, une carte par état|  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : au premier lancement, creation de pret.sqlite, mais au 2e, les donnees sont reinitialisees. le role PDO::ERRMODE_EXCEPTION  est que si une requete echoue, l'erreur est directement affichee. sqlite est non versionne car c'est un fichier de donnee et il change tout le temps

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :` <?= ... ?>` et `<?php echo ... ?>` n ont aucune difference, ils ont le meme effet. `int` pour que ce qui est affiche soit toujours un nombre

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : apres enregistrement, c est directement redirige vers liste donc F5 actualise juste la liste. Sans redirection, la page serait le meme formulaire F5 renvoie leformulaire, ce qui pourrait créer un deuxième prêt identique.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : avant 50 lignes étaient identiques dans chaque page (head, navigation, footer, scripts), soit environ 200 lignes en double sur les 4 pages. si le fichier manque, include continue avec un avertissement, require arrête completement la page. header.php dépend de variables créées ailleurs ($titre, $page). Si on les oublie, il y a une erreur difficile a trouver.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non elle protege uniquement contre les injections sql. les deux ne sont pas interchangeables : la requête préparée sert quand on envoie une valeur à la base, l'échappement sert quand on affiche une valeur dans la page

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | message d alerte : « Veuillez completer les infos » et « Veuillez entrer un email valide » ; pas enregistré  | oui |
| E-mail invalide | message « Veuillez entrer un email valide », les autres valeurs restent | oui |
| Retour antérieur à la sortie | message « La date de retour doit être ulterieure à la date de sortie » | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers liste.php, l'équipement passe en « Prêté »  | oui |
| Actualisation (F5) après enregistrement | la liste se recharge, pas de doublon de pret | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | messafe « L'équipement n'est pas disponible », pas d enregistrement | oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : Caméra, seule la caméra s'affiche
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`, tous les équipements s'affichent. le ' ferme le texte et le reste est lu comme du sql, donc on peut changer la requête
- **Correction appliquée** (copiez la ligne de code) : `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'); $stmt->execute(['%' . $q . '%']);`
- **Résultat après correction** : aucun résultat, le texte est cherché tel quel

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : une alerte « XSS » s'affiche à l'ouverture de la page, le nom n apparaît pas dans l'historique
- **Explication** : le nom est mis tel quel dans le HTML, donc le navigateur voit une vraie balise script et l'exécute. un pirate pourrait faire exécuter n'importe quel code à tous ceux qui ouvrent la page
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`, plus d'alerte, le texte `<script>alert('XSS')</script>` s'affiche simplement

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : environ 15 min, validation écrite seule, mais les erreurs ne s'affichaient pas
- **Prompt envoyé** : partie PHP de création des erreurs et affichage de l'erreur
- **Réponse retenue** (résumé) : $erreurs doit être un tableau ([]) et chaque erreur ajoutée avec $erreurs[] = ... ; j'ai mis dans $erreur (sans s), ce qui écrasait le message
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** : formulaire vide envoyé, plusieurs messages d'erreur affichés
- **Apprentissage** (une phrase, avec vos mots) : je dois mettre les erreurs dans un tableau si il peut y en avoir plusieurs

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : vérification de l'état écrite avec query et concaténation, résultat lu avec fetchAll
- **Prompt envoyé** : code de la vérification « équipement réellement disponible »
- **Réponse retenue** (résumé) : requête préparée (prepare + execute avec ?) et fetchColumn pour récupérer une seule valeur
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** : test avec la valeur de l'option modifiée dans les outils de développement, alerte « équipement non disponible »
- **Apprentissage** (une phrase, avec vos mots) : fetchAll renvoie un tableau de lignes, fetchColumn renvoie une seule valeur

### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : value des options avec la référence (comme en séance 1)
- **Prompt envoyé** : je mets quoi comme velue ref ou id
- **Réponse retenue** (résumé) : utiliser l'id, car equipement_id est un entier et ?equipement=3 utilise un id
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** : formulaire.php?equipement=3 présélectionne le Raspberry Pi 4
- **Apprentissage** (une phrase, avec vos mots) : identifier par id plutot que ref 

### Échange n° 4

- **Partie / niveau** : Partie 4, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : environ 15 min, requête écrite avec query et la variable entre guillemets simples ; historique affiché sans boucle ; bouton Emprunter avec le paramètre equipement_id
- **Prompt envoyé** : code de detail.php envoyé pour relecture
- **Réponse retenue** (résumé) : requête préparée + fetch() pour un seul équipement ; foreach sur les prêts ; même nom de paramètre (equipement) que dans formulaire.php ; http_response_code(404) si l'équipement n'existe pas
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** : tests avec ?id=1, ?id=2, ?id=999 et le bouton Emprunter (Raspberry Pi présélectionné)
- **Apprentissage** (une phrase, avec vos mots) : les noms des paramètres doivent être identiques entre la page qui envoie et la page qui lit

### Échange n° 5

- **Partie / niveau** : Partie 5, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : environ 5 min, repérage des parties qui changent d une page a l autre 
- **Prompt envoyé** : demande du nombre de lignes identiques entre les pages
- **Réponse retenue** (résumé) : environ 30 lignes identiques pour le haut (head + navigation) et environ 50 au total par page avec le footer et les scripts
- **Réponse rejetée ou modifiée**, avec la raison : aucune
- **Vérification effectuée** : relecture des pages pour confirmer les lignes en commun
- **Apprentissage** (une phrase, avec vos mots) : une grande partie du HTML était répétée dans chaque page

### Échange n° 6

- **Partie / niveau** : Partie 6, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : alerte XSS obtenue, mais le nom etait invisible 
- **Prompt envoyé** : capture de l'alerte, puis capture de l'historique avec le nom vide
- **Réponse retenue** (résumé) : sans échappement, le navigateur lit le nom comme une vraie balise script et l'exécute ; le nom vide montrait que e() n'était pas encore remis ou que le fichier n'était pas enregistré
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** : e() remis, fichier enregistré, page rechargée : plus d'alerte et le texte du script s'affiche
- **Apprentissage** (une phrase, avec vos mots) : une faille XSS stockée en base touche tous ceux qui ouvrent la page


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Warning: Trying to access array offset on false in /Users/soary/ITU/M1/remise-a-niveau-ETU003556/seance-02/detail.php on line 21 | Avec un id inexistant, fetch() renvoie false, et je lisais $equipement['etat'] | if ($equipement && $equipement['etat'] === 'Disponible') | Vérifier qu'un résultat existe avant de lire ses colonnes |
| Warning: Undefined variable $q in /Users/soary/ITU/M1/remise-a-niveau-ETU003556/seance-02/liste.php on line 19 | $q utilisée dans le champ de recherche mais j ai oublie de le creer | $q = $_GET['q'] ?? ''; dans le bloc PHP avant le require du header | Créer les variables avant de les utiliser |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : une seule requête `SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat` dans index.php, puis une carte Bootstrap par état avec la même couleur que les badges de la liste
- **Résultat** (captures dans `journal/seance-02/captures/`) : tableau-de-bord.png
- **Limites constatées** : un état sans aucun équipement n'apparaît pas (pas de carte à 0) ; les couleurs sont écrites en double dans liste.php, detail.php et index.php

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
get c est pour la lecture, post envoi les donnee dals les requete pour creer ou modifier. GET : detail.php?id=1 ; POST : l'enregistrement d'un prêt dans formulaire.php

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
pour que ce qui est renvoyer par l user n est pas directement dans la requete, elle protege contre les injection
**3\. Rôle de `htmlspecialchars`, et faille évitée**
htmlspecialchars transforme <, >, " en texte simple avant l'affichage, ca évite la faille XSS
**4\. Pourquoi rediriger après un POST réussi ?**
pour que F5 ne renvoie pas le formulaire, ce qui créerait un prêt en double
**5\. Différence entre `include` et `require`**
si le fichier manque, include continue avec un avertissement, require arrête completement la page. header.php dépend de variables créées ailleurs ($titre, $page). Si on les oublie, il y a une erreur difficile a trouver.
**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
le SQL est melange au HTML dans chaque page, les couleurs des états et la connexion sont repetees dans plusieurs fichiers

---

## 9\. Bilan

- **Une notion maintenant claire** : la faille XSS et l'injection SQL
- **Une notion encore floue** : les transactions
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  inc/db.php, `return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8')`
- **Part du travail assistée par l'IA** (estimation en %) :  40%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. le SQL est melabge au HTML dans chaque page 2\. les couleurs des etars sont repetees dans plusieurs fichiers 3\. la validation du formulaire est écrite directement dans la page
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-02/` du dépôt public  
- [ ] Captures dans `journal/seance-02/captures/`  
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ] Tag `seance-02` créé et poussé