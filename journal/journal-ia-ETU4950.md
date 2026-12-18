# Journal IA : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : 
- **Numéro d'étudiant** : ETU

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 [heure] | Claude | Aide pour organiser le TP cantine en binôme : répartition des tâches T1 à T8 et ordre des tours entre Udo et moi, dans un fichier `ORDRE-DE-TRAVAIL.md`. | **Modifiée.** Le premier planning faisait commencer Udo et prévoyait des relectures et tests croisés. Avec Udo, nous avons décidé que je commence et sans tâches croisées ni communes : le fichier a été refait dans ce sens. | Planning comparé à l'énoncé et accepté par Udo et moi. [à compléter si autre vérification] | Aucun (fichier de travail, pas dans le dépôt) |
| 2 | 2026-12-18 15:51 | Claude | J'ai demandé à Claude de m'aider à réaliser le TP cantine en binôme et de me fournir le code de mes tâches T1 (route POST /reserver) et T2 (validation R1 et R2) | **Gardée en partie.** J'ai pris `public/index.php` (T1) et `src/Validation.php` (T2). **Rejetée** : le fichier `Disponibilite.php` (R3 et R4), qui est la tâche T3 d'Udo, pas la mienne ; je l'ai fait retirer. [à compléter : ce que j'ai modifié dans le code, si c'est le cas] | [à compléter après test : cas N1-01 à N1-14 passés dans le navigateur, avec le résultat de chacun] | [à compléter : hash T1] / [à compléter : hash T2] |
| 3 | 2026-12-18 [heure] | Claude | Demande d'une phrase résumant ma demande pour remplir ce journal, puis de compléter ce journal d'après ce qui a été fait. | **Gardée.** Texte de ce journal relu et corrigé par moi. | Relecture : les lignes correspondent à ce qui s'est passé dans la conversation. | Aucun (journal, pas de commit de code) |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : Claude m'a d'abord fourni aussi le fichier `Disponibilite.php` (T3), alors que cette tâche est celle d'Udo. Je l'ai vu en relisant la répartition des tâches. De plus, Claude n'a pas pu exécuter le code (PHP non disponible chez lui) : il fallait donc le vérifier moi-même avec les jeux d'essai. [à compléter : tout autre problème trouvé pendant mes tests]
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : [à compléter avec une partie que tu sais vraiment expliquer, par exemple pourquoi `lireDate` compare la date reformatée au texte saisi, ou comment R2 compte « premier et dernier jour compris » avec `diff()->days + 1`]
