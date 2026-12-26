import type { LiveLoader } from 'astro/loaders';
import { API_URL } from 'astro:env/server';

interface ApiProduct extends Record<string, unknown> {
  slug: string;
}

/** Oltre questo tempo la pagina smette di aspettare Laravel */
const TIMEOUT_MS = 3000;

/** Restituisce `undefined` se la risorsa non esiste */
async function fetchApi<T>(path: string): Promise<T | undefined> {
  const response = await fetch(new URL(path, API_URL), {
    headers: { Accept: 'application/json' },
    signal: AbortSignal.timeout(TIMEOUT_MS),
  });

  if (response.status === 404) return undefined;
  if (!response.ok) {
    throw new Error(`L'API ha risposto ${response.status} a ${path}`);
  }

  const { data } = (await response.json()) as { data: T };
  return data;
}

/**
 * Legge i prodotti da Laravel a ogni visita. Gli errori non vanno gestiti
 * qui: Astro li raccoglie e li passa alla pagina come `error`.
 */
export function productsLoader(): LiveLoader<ApiProduct, { id: string }> {
  return {
    name: 'gingershop-products',

    async loadCollection() {
      const products = await fetchApi<ApiProduct[]>('/api/products');
      if (!products) throw new Error("L'API non ha trovato /api/products");

      return {
        entries: products.map((product) => ({
          id: product.slug,
          data: product,
        })),
      };
    },

    async loadEntry({ filter }) {
      const product = await fetchApi<ApiProduct>(
        `/api/products/${encodeURIComponent(filter.id)}`,
      );

      return product && { id: product.slug, data: product };
    },
  };
}
