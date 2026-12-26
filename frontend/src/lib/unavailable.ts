/**
 * Laravel non risponde. Il codice 503 dice a Google che il problema è
 * temporaneo: ripassa più tardi, invece di togliere la pagina dai risultati.
 */
export function markUnavailable(
  response: ResponseInit & { readonly headers: Headers },
  error: Error,
): void {
  console.error(error);
  response.status = 503;
  response.headers.set('Retry-After', '120');
}
