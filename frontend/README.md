# E-DEC — Portail Numérique des Diplômes

Plateforme officielle (démo) de délivrance numérique de diplômes — République du Congo.

Ce projet est une **application React (SPA) standard**, migrée depuis une base TanStack Start
(SSR + file-based routing). Le rendu, le design et toutes les pages sont strictement identiques ;
seule l'infrastructure technique a changé.

## Stack

- **React 18** + **TypeScript**
- **Vite** — bundler et serveur de dev
- **React Router v6** — routing client (remplace TanStack Router)
- **Tailwind CSS v3** — styling (mêmes tokens/couleurs/utilitaires que l'original)

## Démarrage

```bash
npm install
npm run dev
```

L'application sera disponible sur `http://localhost:5173`.

## Build de production

```bash
npm run build
npm run preview   # pour prévisualiser le build localement
```

Le résultat est un site **100 % statique** dans `dist/` : il peut être déployé sur n'importe quel
hébergeur statique (Vercel, Netlify, Cloudflare Pages, GitHub Pages, etc.) sans serveur Node requis.

## Structure

```
src/
├── components/
│   ├── SiteHeader.tsx       # Header + Footer partagés
│   └── ErrorBoundary.tsx    # Gestion des erreurs React (remplace errorComponent)
├── hooks/
│   └── useDocumentHead.ts   # Gère <title> / meta description par page
├── pages/
│   ├── Landing.tsx          # "/"              — page d'accueil
│   ├── Connexion.tsx        # "/connexion"      — connexion diplômé
│   ├── TableauDeBord.tsx    # "/tableau-de-bord" — espace personnel (démo)
│   └── Verification.tsx     # "/verif/:token"   — vérification publique du diplôme
│   └── NotFound.tsx         # 404
├── lib/utils.ts
├── styles.css
├── App.tsx                  # Déclaration des routes
└── main.tsx                 # Point d'entrée
```

## Différences vs. l'original (TanStack Start)

- Le routing par fichiers (`createFileRoute`) est remplacé par des routes déclarées dans `App.tsx`
  (`react-router-dom`).
- Le rendu SSR / le serveur Nitro (`server.ts`, `start.ts`) ont été retirés : c'est désormais un
  SPA 100 % côté client.
- Les composants UI shadcn/Radix (non utilisés par les 4 pages existantes) n'ont pas été repris,
  pour garder le projet léger. Ils peuvent être réintroduits facilement si besoin (`npx shadcn add ...`).
- `@tanstack/react-query` a été retiré car aucune page ne l'utilisait.

## Pages disponibles

| Route | Description |
|---|---|
| `/` | Page d'accueil — présentation du service |
| `/connexion` | Formulaire de connexion (démo, non fonctionnel) |
| `/tableau-de-bord` | Espace personnel avec le diplôme à télécharger (démo) |
| `/verif/:token` | Page publique de vérification d'authenticité d'un diplôme |
