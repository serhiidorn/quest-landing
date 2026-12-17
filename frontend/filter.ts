import { matches, type Team } from './match'
import { find, page, prefersCalm, text } from './page'

/** Shows only the quests that suit the team. Tells the booking form how many players were chosen. */
export function mountFilter(onPlayers: (players: number) => void): void {
  const form = find<HTMLFormElement>('[data-filter]')
  const count = find('[data-filter-count]')
  const empty = find('[data-filter-empty]')
  const cards = [...document.querySelectorAll<HTMLElement>('[data-quest]')]

  const apply = () => {
    const data = new FormData(form)
    const team: Team = {
      players: Number(data.get('players')),
      difficulty: String(data.get('difficulty')),
      age: Number(data.get('age')),
    }
    const suitable = new Set(page.quests.filter((quest) => matches(quest, team)).map((quest) => quest.id))
    const update = () => {
      for (const card of cards) card.hidden = !suitable.has(Number(card.dataset.quest))
      empty.hidden = suitable.size > 0
    }
    if (document.startViewTransition && !prefersCalm()) document.startViewTransition(update)
    else update()
    count.textContent = text('results', { count: suitable.size })
    if (team.players) onPlayers(team.players)
  }

  const choose = (name: string, value: string) => {
    const field = form.elements.namedItem(name)
    if (field instanceof RadioNodeList || field instanceof HTMLSelectElement) field.value = value
  }

  form.addEventListener('change', apply)
  form.addEventListener('submit', (event) => event.preventDefault())
  find('[data-filter-reset]').addEventListener('click', () => {
    form.reset()
    apply()
    find<HTMLInputElement>('input', form).focus()
  })

  // "Games for children" and "Games for a group" open the list already filtered.
  for (const link of document.querySelectorAll<HTMLElement>('[data-audience]')) {
    link.addEventListener('click', () => {
      if (link.dataset.audience === 'work') return
      form.reset()
      if (link.dataset.audience === 'kids') choose('age', '10')
      else choose('players', '6')
      apply()
    })
  }
}
