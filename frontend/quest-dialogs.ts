import { loadDays } from './api'
import { nearDate } from './booking/dates'
import type { BookingForm } from './booking/form'
import { create, find, text } from './page'

const NEAREST_TIMES = 4

/** Quest details open in a native dialog: focus, Esc and the top layer come from the browser. */
export function mountQuestDialogs(booking: BookingForm): void {
  for (const dialog of document.querySelectorAll<HTMLDialogElement>('[data-quest-dialog]')) {
    const quest = Number(dialog.dataset.questDialog)

    // Browsers without command buttons get the same behaviour from here.
    for (const button of document.querySelectorAll<HTMLButtonElement>(`[commandfor="${dialog.id}"]`)) {
      button.addEventListener('click', () => {
        const opens = button.getAttribute('command') === 'show-modal'
        if (opens) void showNearest(dialog, quest, booking)
        if ('command' in button) return
        if (opens) dialog.showModal()
        else dialog.close()
      })
    }
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) dialog.close()
    })
  }

  for (const link of document.querySelectorAll<HTMLElement>('[data-book]')) {
    link.addEventListener('click', (event) => {
      event.preventDefault()
      link.closest('dialog')?.close()
      booking.open(Number(link.dataset.book))
    })
  }
}

async function showNearest(dialog: HTMLDialogElement, quest: number, booking: BookingForm): Promise<void> {
  const list = find('[data-nearest]', dialog)
  list.textContent = text('loading')
  try {
    const free = (await loadDays(quest)).flatMap(({ date, times }) =>
      times.filter((slot) => slot.free).map(({ time }) => ({ date, time })),
    )
    list.replaceChildren(
      ...free.slice(0, NEAREST_TIMES).map(({ date, time }) => {
        const button = create('button', { type: 'button' }, create('small', {}, nearDate(date)), create('b', {}, time))
        button.addEventListener('click', () => {
          dialog.close()
          booking.open(quest, date, time)
        })
        return button
      }),
    )
    if (free.length === 0) list.textContent = text('no_times')
  } catch {
    list.textContent = text('load_failed')
  }
}
