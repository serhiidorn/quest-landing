import { expect, test } from 'vitest'
import { matches } from '../../frontend/match'

const quest = { minPlayers: 3, maxPlayers: 6, difficulty: 'hard', age: 16 }
const anyone = { players: 0, difficulty: '', age: 0 }

test('an empty filter shows everything', () => {
  expect(matches(quest, anyone)).toBe(true)
})

test.each([
  [2, false],
  [3, true],
  [6, true],
  [7, false],
])('team of %i: %s', (players, expected) => {
  expect(matches(quest, { ...anyone, players })).toBe(expected)
})

test.each([
  [14, false],
  [16, true],
])('youngest player is %i: %s', (age, expected) => {
  expect(matches(quest, { ...anyone, age })).toBe(expected)
})

test('every condition must hold', () => {
  expect(matches(quest, { players: 4, difficulty: 'hard', age: 16 })).toBe(true)
  expect(matches(quest, { players: 4, difficulty: 'easy', age: 16 })).toBe(false)
})
