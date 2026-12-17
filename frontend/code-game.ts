import { ApiError, checkCode } from './api'
import { mountLamp } from './lamp'
import { find, page, text } from './page'

const STORAGE_KEY = 'case-code'

/** The accepted code lives until the tab is closed, so it survives a switch of the language. */
export const savedCode = (): string => sessionStorage.getItem(STORAGE_KEY) ?? ''

/** Three clues under the lamp or behind the buttons, and the code they make. */
export function mountCodeGame(onSolved: () => void): void {
  const found = new Set<string>()
  const status = find('[data-clue-status]')
  const cards = [...document.querySelectorAll<HTMLElement>('[data-clue-card]')]

  const reveal = (id: string) => {
    if (found.has(id)) return
    found.add(id)
    const card = cards.find((item) => item.dataset.clueCard === id)
    if (card) {
      const clue = find('.clue__text', card)
      clue.textContent = clue.dataset.text ?? ''
      card.toggleAttribute('data-found', true)
      find('button', card).hidden = true
    }
    status.hidden = false
    status.textContent = found.size === cards.length ? text('clues_all') : text('clues_found', { found: found.size })
  }

  for (const card of cards) {
    find('button', card).addEventListener('click', () => reveal(card.dataset.clueCard ?? ''))
  }
  mountLamp(find('[data-lamp-stage]'), find<HTMLButtonElement>('[data-lamp-toggle]'), reveal)

  const form = find<HTMLFormElement>('[data-code-form]')
  const input = find<HTMLInputElement>('input', form)
  const answer = find('#code-answer')

  const showSolved = () => {
    form.toggleAttribute('data-solved', true)
    input.value = savedCode()
    input.readOnly = true
    find<HTMLButtonElement>('button', form).hidden = true
    answer.textContent = text('code_right', { percent: page.pricing.codeDiscountPercent })
    status.hidden = true
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault()
    if (input.readOnly) return
    const code = input.value.trim()
    try {
      await checkCode(code)
      sessionStorage.setItem(STORAGE_KEY, code)
      showSolved()
      onSolved()
    } catch (error) {
      const reason = error instanceof ApiError ? error.code : 'network'
      answer.textContent = text(
        reason === 'wrong_code' ? 'code_wrong' : reason === 'too_many' ? 'error_too_many' : 'load_failed',
      )
      input.select()
    }
  })

  if (savedCode()) showSolved()
}
