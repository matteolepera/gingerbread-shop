# Gingershop

Shop dimostrativo di biscotti gingerbread. Progetto di studio: gli ordini sono simulati e non si paga nulla.

## Struttura

| Cartella    | Cosa contiene                            |
| ----------- | ---------------------------------------- |
| `frontend/` | Il sito, con Astro, React e Tailwind CSS |
| `backend/`  | API REST con Laravel e MySQL             |

## Avviare il sito

Serve Node 22.23.4 o superiore.

```bash
cd frontend
npm install
npm run dev
```

Il sito è su <http://localhost:4321>.

## Avviare le API

Servono PHP 8.4, Composer e MySQL 8.4.

> Laravel non trova le migration se il percorso del progetto contiene parentesi quadre, per esempio `[1]Projects`.

1. Crea i database `gingerbread_shop` e `gingerbread_shop_test`, con un utente MySQL che possa usarli entrambi. Il secondo viene svuotato a ogni esecuzione dei test.
2. Prepara la configurazione:

   ```bash
   cd backend
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. Scrivi utente e password di MySQL in `backend/.env`.
4. Crea le tabelle, inserisci i biscotti e avvia il server:

   ```bash
   php artisan migrate --seed
   composer dev
   ```

| API                        | Cosa restituisce                  |
| -------------------------- | --------------------------------- |
| `GET /api/products`        | I prodotti pubblicati             |
| `GET /api/products/{slug}` | Un prodotto, oppure un errore 404 |

L'indirizzo di base è <http://localhost:8000>. I prezzi sono in centesimi: `890` vale 8,90 €.

## Controlli

Da `frontend/`:

| Comando                | Cosa controlla                              |
| ---------------------- | ------------------------------------------- |
| `npm run format:check` | Formattazione. `npm run format` la corregge |
| `npm run lint`         | Errori e cattive abitudini nel codice       |
| `npm run check`        | Tipi TypeScript, anche nei file `.astro`    |
| `npm run build`        | Che il sito si generi senza errori          |

Da `backend/`:

| Comando                 | Cosa controlla                               |
| ----------------------- | -------------------------------------------- |
| `composer format:check` | Formattazione. `composer format` la corregge |
| `composer test`         | Che le API si comportino come previsto       |

GitHub li esegue tutti a ogni pull request.
