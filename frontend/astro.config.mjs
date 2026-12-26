// @ts-check
import { defineConfig, envField, fontProviders } from 'astro/config';

import node from '@astrojs/node';
import react from '@astrojs/react';
import tailwindcss from '@tailwindcss/vite';
import sitemap from '@astrojs/sitemap';

// https://astro.build/config
export default defineConfig({
  integrations: [react(), sitemap()],

  // Genera a ogni visita le pagine con `prerender = false`; le altre in build
  adapter: node({ mode: 'standalone' }),

  env: {
    schema: {
      // "secret": letta dal server all'avvio, mai inserita nel codice del browser
      API_URL: envField.string({
        context: 'server',
        access: 'secret',
        url: true,
        default: 'http://localhost:8000',
      }),
    },
  },

  // Scaricati in build e serviti dal nostro sito, senza richieste a terzi
  fonts: [
    {
      provider: fontProviders.fontsource(),
      name: 'Young Serif',
      cssVariable: '--font-young-serif',
      weights: [400],
      styles: ['normal'],
      subsets: ['latin'],
      fallbacks: ['serif'],
    },
    {
      provider: fontProviders.fontsource(),
      name: 'Figtree',
      cssVariable: '--font-figtree',
      weights: ['300 900'],
      styles: ['normal'],
      subsets: ['latin'],
      fallbacks: ['sans-serif'],
    },
  ],

  vite: {
    plugins: [tailwindcss()],
  },
});
