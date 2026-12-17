import type { Quest } from './page'

/** What the visitor chose in the filter. Zero and an empty string mean "any". */
export interface Team {
  players: number
  difficulty: string
  /** Age of the youngest player. */
  age: number
}

export function matches(quest: Pick<Quest, 'minPlayers' | 'maxPlayers' | 'difficulty' | 'age'>, team: Team): boolean {
  return (
    (!team.players || (team.players >= quest.minPlayers && team.players <= quest.maxPlayers)) &&
    (!team.difficulty || team.difficulty === quest.difficulty) &&
    (!team.age || team.age >= quest.age)
  )
}
