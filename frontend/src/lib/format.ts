/** 690, 'EUR' → "6,90 €" */
export function formatPrice(cents: number, currency: string): string {
  return new Intl.NumberFormat('it-IT', { style: 'currency', currency }).format(
    cents / 100,
  );
}
