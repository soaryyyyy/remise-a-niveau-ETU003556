# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003556 |
| **Nom et prénom** | RABEZANDRINA Soary Mbolatiana Rahamefy |
| **Date** | 21/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/soaryyyyy/remise-a-niveau-ETU003556 |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 21h15 | 1 | Completer les trous dans liste.html et ajout de 3 equipements| Validateur W3C indisponinle | à refaire plus tard |
| 21h40 | 2 | Completer les trous dans fromulaire.html, ajout equipemets, test validation, et focus des labels |  |  |
| 21:55  | 3 | Ajout de bootstrap : navbar, main, tableau, footer | Difficulté à se repérer dans la doc, utilisation doc faux, active est sans effet| placer les liens dans navbar-nav |
| 23h25 | 4 | tests et captures, ajout de table-responsive | le tableau dépassait a l'ecran | utilisation de table-responsive |
| 23h40 | 5 | Création de detail.html | disponible lasa teo ambany titre  | Ajout de d-flex justify-content-between align-items-center |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport sert à adapter l'affichage à la largeur reelle de l'ecran : sans ça, le contenu est affiché a l'echelle d'un ecran de PC et il faut zoomer pour voir. On separe thead et tbody pour permettre à ceux qui font le CSS de distinguer le titre et les donnees d'un tableau 

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id c'est pour les css et les js, name pour la valeur a recuperer avec php

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : a partir de 992 px, c'est navbar-expand-lg (large) qui commande ce seuil

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** : quelques minutes, validator.w3.org renvoie « 503 Service Unavailable »
- **Prompt envoyé** :  « 503 Service Unavailable »
- **Réponse retenue** : le site est en panne, possibilite de verifier en local ou via autre site
- **Réponse rejetée ou modifiée** : validator.nu propose comme alternative, mais il est aussi en panne
- **Vérification effectuée** :  validation à refaire quand le site W3C remarche
- **Apprentissage** : il faut prevoir une solution locale ou revalider plus tard

### Échange n° 2

- **Partie / niveau** :  Partie 3, niveau 2
- **Essai seul avant le prompt** :  environ 5 min, navbar ecrite avec les classes de la doc (md:navbar-expand, bg-1), aucun effet sur la page
- **Prompt envoyé** :  pourquoi ca n'a aucun effet alors que le doc contient cela 
- **Réponse retenue** :  j'étais sur la doc Bootstrap v6, alors que le TP utilise la version 5.3.3 ; il faut changer la version de la doc
- **Réponse rejetée ou modifiée** :  aucune
- **Vérification effectuée** :  les nouvelles class fonctionnent
- **Apprentissage** : verifier la version de la documentation

### Échange n° 3

- **Partie / niveau** :  Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : environ 10 min, active ajouté sur le lien mais aucune différence visible 
- **Prompt envoyé** :  pourquoi je ne voit pas de difference la page ?
- **Réponse retenue** (résumé) :  active n'a effet que si le lien a nav-link et qu'il se trouve dans une div navbar-nav
- **Réponse rejetée ou modifiée**, avec la raison :  utilisation de fw-bold, non retenue car l'effet par defaut suffit
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  test dans le navigateur, le lien actif apparaît plus foncé que l'autre
- **Apprentissage** (une phrase, avec vos mots) : une classe Bootstrap comme active ne marche que si la structure HTML autour est respectee (navbar-nav > nav-link).

### Échange n° 4

- **Partie / niveau** :  Partie 4, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : environ 5 min, ajout de `table-responsive`, la colonne Action reste coupée à 360 px
- **Prompt envoyé** : « c'est encore coupé » (avec capture à 360 px)
- **Réponse retenue** (résumé) :  c'est un comportement normal : le tableau ne déborde plus de la page, il défile horizontalement 
- **Réponse rejetée ou modifiée**, avec la raison :  cacher une colonne  sur mobile (`d-none d-md-table-cell`), non retenu pour garder toutes les informations
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  test en mode mobile à 360 px, le tableau défile sans que la page bouge
- **Apprentissage** (une phrase, avec vos mots) : il faut prevoir comment le tableau s'affiche sur un petit ecran



*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

**4\. Différence entre `container` et `container-fluid`**

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

**6\. Intérêt et coût d'un framework CSS**

---

## 7\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-01/` du dépôt public  
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [ ] Sources placées dans `seance-01/`, commits poussés  
- [ ] Tag `seance-01` créé et poussé