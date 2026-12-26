import { defineLiveCollection } from 'astro:content';

import { productSchema } from './lib/product';
import { productsLoader } from './loaders/products';

const products = defineLiveCollection({
  loader: productsLoader(),
  // Se Laravel cambia la forma dei dati, l'errore dice quale campo non torna
  schema: productSchema,
});

export const collections = { products };
