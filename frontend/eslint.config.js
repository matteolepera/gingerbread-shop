import js from '@eslint/js';
import astro from 'eslint-plugin-astro';
import reactHooks from 'eslint-plugin-react-hooks';
import { defineConfig, globalIgnores } from 'eslint/config';
import globals from 'globals';
import tseslint from 'typescript-eslint';

export default defineConfig([
  globalIgnores(['dist/', '.astro/']),

  js.configs.recommended,
  tseslint.configs.recommended,
  astro.configs['flat/recommended'],

  {
    files: ['src/**/*.{ts,tsx}'],
    languageOptions: { globals: globals.browser },
  },
  {
    // Regole degli hook, per esempio useEffect con dipendenze mancanti
    files: ['src/**/*.tsx'],
    extends: [reactHooks.configs.flat.recommended],
  },
]);
