import type { ImageMetadata } from 'astro';

import casettaDaMontare from '../assets/biscotti/casetta-da-montare.webp';
import fiocchiDiNeve from '../assets/biscotti/fiocchi-di-neve-vegani.webp';
import ominoClassico from '../assets/biscotti/omino-classico.webp';
import ominoGlassato from '../assets/biscotti/omino-glassato.webp';
import renne from '../assets/biscotti/renne-alle-nocciole.webp';
import stelle from '../assets/biscotti/stelle-all-arancia.webp';

interface Illustration {
  image: ImageMetadata;
  alt: string;
}

/** Illustrazioni del progetto, abbinate allo slug del prodotto */
const illustrations: Record<string, Illustration> = {
  'casetta-da-montare': {
    image: casettaDaMontare,
    alt: 'Casetta di pan di zenzero con il tetto glassato',
  },
  'fiocchi-di-neve-vegani': {
    image: fiocchiDiNeve,
    alt: 'Fiocco di neve di pan di zenzero decorato con ghiaccia',
  },
  'omino-classico': {
    image: ominoClassico,
    alt: 'Omino di pan di zenzero semplice',
  },
  'omino-glassato': {
    image: ominoGlassato,
    alt: 'Omino di pan di zenzero con ghiaccia bianca e sciarpa rossa',
  },
  'renne-alle-nocciole': {
    image: renne,
    alt: 'Renna di pan di zenzero con corna al cioccolato',
  },
  'stelle-all-arancia': {
    image: stelle,
    alt: "Stella di pan di zenzero con scorze d'arancia candita",
  },
};

/** Un prodotto nuovo, ancora senza illustrazione, mostra l'omino classico */
export function getIllustration(slug: string): Illustration {
  return (
    illustrations[slug] ?? { image: ominoClassico, alt: 'Biscotto natalizio' }
  );
}
