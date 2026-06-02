# Symfony + PostgreSQL avec Docker

Projet realise dans le cadre du stage des LesAndelys.

Ce projet lance deux conteneurs Docker :

- `lesandelys-symfony` : application PHP Symfony avec Apache.
- `lesandelys-postgres` : base PostgreSQL officielle Docker Hub.

Image PostgreSQL utilisee : `postgres:16-alpine`, issue de l'image officielle :
https://hub.docker.com/_/postgres/

## Fonctionnement

La page web affiche un formulaire qui demande :

- prenom ;
- nom ;
- date de naissance.

Au submit, Symfony calcule l'age, affiche :

```text
Bonjour, prenom, vous avez age ans.
```

Puis stocke dans PostgreSQL :

- prenom ;
- nom ;
- date de naissance ;
- age calcule ;
- date d'enregistrement.

## Demarrer

Copier le fichier d'environnement d'exemple :

```powershell
Copy-Item .env.example .env
```

Adapter ensuite les valeurs de `.env` si besoin.

```powershell
docker compose up --build -d
```

Ouvrir ensuite :

```text
http://localhost:8000
```

Voir le contenu stocke en base :

```text
http://localhost:8000/liste
```

Cette page permet aussi de supprimer une personne avec le bouton `Supprimer`.

## Voir l'etat des conteneurs

```powershell
docker compose ps
```

## Se connecter a PostgreSQL

```powershell
docker exec -it lesandelys-postgres psql -U lesandelys_user -d lesandelys
```

## Verifier les donnees stockees

Dans `psql` :

```sql
SELECT * FROM people ORDER BY created_at DESC;
```

## Arreter

```powershell
docker compose down
```

## Supprimer aussi les donnees

```powershell
docker compose down -v
```

Les donnees sont conservees dans le volume Docker `postgres_data`.
Les scripts SQL places dans `initdb/` sont executes uniquement au premier demarrage, quand le volume PostgreSQL est cree.
