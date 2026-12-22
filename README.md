# Gingershop

Shop dimostrativo di biscotti gingerbread. Progetto di studio: gli ordini sono simulati e non si paga nulla.

## Struttura

| Cartella    | Cosa contiene                            |
| ----------- | ---------------------------------------- |
| `frontend/` | Il sito, con Astro, React e Tailwind CSS |
| `backend/`  | API REST con Laravel e MySQL (in arrivo) |

## Avviare il sito

Serve Node 22.23.4 o superiore.

```bash
cd frontend
npm install
npm run dev
```

Il sito è su <http://localhost:4321>.

## Controlli

Da `frontend/`:

| Comando                | Cosa controlla                              |
| ---------------------- | ------------------------------------------- |
| `npm run format:check` | Formattazione. `npm run format` la corregge |
| `npm run lint`         | Errori e cattive abitudini nel codice       |
| `npm run check`        | Tipi TypeScript, anche nei file `.astro`    |
| `npm run build`        | Che il sito si generi senza errori          |

GitHub li esegue tutti a ogni pull request.
