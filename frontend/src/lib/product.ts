import { z } from 'astro/zod';

/** Un prodotto come lo espone l'API di Laravel (ProductResource) */
export const productSchema = z.object({
  slug: z.string(),
  name: z.string(),
  summary: z.string(),
  description: z.string(),
  price_cents: z.number().int().nonnegative(),
  currency: z.string().length(3),
  weight_grams: z.number().int().positive(),
  ingredients: z.string(),
  allergens: z.array(z.string()),
  in_stock: z.boolean(),
  image_url: z.string().nullable(),
});

export type Product = z.infer<typeof productSchema>;
