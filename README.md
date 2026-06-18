# E-DEC Backend

## État actuel
- Structure MVC PHP natif prête et cohérente pour un MVP backend.
- Routage API principal opérationnel sur les routes de base : `/`, `/auth/login`, `/auth/me`, `/resultats`, `/demandes`, `/diplomes/generer/{id}`.
- JWT et middleware d’authentification optimisés avec contrôle du payload et rôles de base.
- Services résultats/demandes/diplômes enrichis avec validations de base et requêtes PDO préparées.
- Vérification syntaxique validée sur les fichiers modifiés.
- Vérification runtime confirmée : la route `/` répond bien avec `{"success":true,"message":"E-DEC backend is running"}`.

## Ce qui reste à faire
1. Installer les dépendances Composer (`vendor/`) sur la machine cible, car l’environnement actuel ne les possède pas encore.
2. Brancher la vraie base PostgreSQL locale/serveur avec identifiants valides et tester les endpoints DB réels.
3. Finaliser les vraies validations métier, les rôles JWT et les profils utilisateurs depuis la base.
4. Connecter la génération PDF/QR/mail à la logique de diplôme et à la table `diplomes`.
5. Ajouter les endpoints de production manquants (`/auth/register`, `/demandes/mes-demandes`, `/verify/{token}`, imports CSV, etc.).

## Verdict final
Le backend est désormais structurés et vérifié sur le plan PHP/routage/JWT, mais il n’est pas encore complètement opérationnel en production tant que les dépendances Composer et la vraie base PostgreSQL ne sont pas disponibles sur l’environnement cible.
