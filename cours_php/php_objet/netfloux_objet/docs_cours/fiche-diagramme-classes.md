# Fiche : diagramme de classes

## Une classe

Une classe est une boîte en 3 parties : **nom**, **attributs**, **méthodes**.

| Symbole                      | Sens                           |
| ---------------------------- | ------------------------------ |
| `+`                          | public                         |
| `-`                          | private                        |
| `#`                          | protected                      |
| _nom en italique_            | classe abstraite               |
| membre souligné              | static (ex. `getConnexion`)    |
| `«controller»`, `«model»`... | stéréotype : rôle de la classe |

## Les relations

| Relation       | Trait                                  | Se lit                               | Dans le projet                           |
| -------------- | -------------------------------------- | ------------------------------------ | ---------------------------------------- |
| Généralisation | plein, triangle vide                   | « est un »                           | `MovieModel` → `Model`                   |
| Réalisation    | pointillés, triangle vide              | « implémente »                       | `MovieCtrl` → `ControllerInterface`      |
| Composition    | plein, losange plein côté propriétaire | « possède, ne survit pas sans »      | `MovieCtrl` → `MovieModel`               |
| Agrégation     | plein, losange vide                    | « contient, mais peut exister seul » | non utilisée                             |
| Association    | plein, flèche ouverte                  | « garde en attribut »                | alternative à la composition             |
| Dépendance     | pointillés, flèche ouverte             | « utilise ponctuellement »           | `Model` → `Database`, `Database` → `PDO` |

La flèche part de la classe qui **utilise** et pointe vers celle qui est **utilisée**. Seul le losange fait exception : il se place côté propriétaire.

## La multiplicité

Uniquement sur les associations et les compositions.

| Écriture      | Sens              |
| ------------- | ----------------- |
| `1`           | exactement un     |
| `0..1`        | zéro ou un        |
| `*` ou `0..*` | zéro ou plusieurs |
| `1..*`        | au moins un       |

## Choisir la relation en lisant le code

| Dans le code                                            | Relation            |
| ------------------------------------------------------- | ------------------- |
| `extends`                                               | généralisation      |
| `implements`                                            | réalisation         |
| `new X()` stocké en attribut                            | composition         |
| `new` dans `__construct()`                              | multiplicité `1`    |
| `new` dans une autre méthode                            | multiplicité `0..1` |
| classe utilisée dans une méthode ou via un appel static | dépendance          |

## Application au projet

| Relation                      | Type         | Multiplicité                          | Nom de la flèche |
| ----------------------------- | ------------ | ------------------------------------- | ---------------- |
| `MovieCtrl` → `MovieModel`    | composition  | `1` / `1`                             | `movieModel`     |
| `MovieCtrl` → `CategoryModel` | composition  | `1` / `1`                             | `categoryModel`  |
| `MovieCtrl` → `OmdbService`   | composition  | `1` / `0..1` (créé dans `addMovie()`) | `omdbService`    |
| `UserCtrl` → `UserModel`      | composition  | `1` / `1`                             | `userModel`      |
| `Model` → `Database`          | dépendance   |                                       | `getConnexion()` |
| `Database` → `PDO`            | direct assos |                                       |                  |
| `Model` → `PDO`               | direct assos |                                       |                  |

`PDO` est une classe native de PHP, pas une classe du projet : une simple dépendance suffit.

## Dans StarUML

- La visibilité d'une flèche (`-` / `+` devant le nom) se règle avec la propriété **Visibility** de l'extrémité, pas dans le champ **Name**.
- La multiplicité se remplit dans le champ **Multiplicity** de chaque extrémité.
- Pour une composition : **aggregation** = `composite` sur l'extrémité côté propriétaire.
