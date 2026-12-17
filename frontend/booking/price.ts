import type { PricingRules } from '../page'

export interface Price {
  base: number
  extraPlayers: number
  weekend: number
  discount: number
  total: number
}

/**
 * The same formula as app/Pricing.php, to show the price without a request.
 * Without a date the price is for a weekday.
 * Both are checked against tests/prices.json. The sum to pay is always the one the server counts.
 */
export function calculatePrice(
  rules: PricingRules,
  questPrice: number,
  date: string,
  players: number,
  withCode: boolean,
): Price {
  const extraPlayers = Math.max(0, players - rules.includedPlayers) * rules.extraPlayer
  const weekday = date ? new Date(`${date}T12:00:00Z`).getUTCDay() : 1
  const weekend = weekday === 0 || weekday === 6 ? rules.weekend : 0
  const full = questPrice + extraPlayers + weekend
  const discount = withCode ? Math.floor((full * rules.codeDiscountPercent + 50) / 100) : 0

  return { base: questPrice, extraPlayers, weekend, discount, total: full - discount }
}
