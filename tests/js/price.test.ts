import { expect, test } from 'vitest'
import { calculatePrice } from '../../frontend/booking/price'
import examples from '../prices.json'

// The numbers from config/app.php and config/quests.php. The PHP test reads the same examples from the real config.
const rules = { includedPlayers: 4, extraPlayer: 200, weekend: 200, codeDiscountPercent: 15 }
const questPrices: Record<number, number> = { 112: 1400, 148: 1800, 231: 1200, 304: 1300 }

test.each(examples)('price: $about', ({ quest, date, players, code, total, discount }) => {
  const price = calculatePrice(rules, questPrices[quest] ?? 0, date, players, code)
  expect([price.total, price.discount]).toEqual([total, discount])
})
