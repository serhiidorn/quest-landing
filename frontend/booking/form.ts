import { ApiError, type Booking, type Day, loadDays, sendBooking } from '../api'
import { savedCode } from '../code-game'
import { create, find, money, page, scrollToSection, text } from '../page'
import { dayOfMonth, fullDate, isWeekend, shortMonth, shortWeekday } from './dates'
import { calculatePrice } from './price'
import { isName, isPhone } from './validate'

type Field = 'quest' | 'players' | 'time' | 'name' | 'phone'

const FIELDS: Field[] = ['quest', 'players', 'time', 'name', 'phone']

export interface BookingForm {
  /** Opens the form with a quest, and with a date and time if they are already known. */
  open(quest: number, date?: string, time?: string): void
  choosePlayers(players: number): void
  refreshPrice(): void
}

export function mountBooking(): BookingForm {
  const form = find<HTMLFormElement>('[data-booking]')
  const receipt = find('[data-receipt]')
  const when = find('[data-when]')
  const whenState = find('[data-when-state]')
  const dayList = find('[data-days]')
  const timeList = find('[data-times]')
  const submit = find<HTMLButtonElement>('button[type=submit]', form)
  const formError = find('[data-booking-error]')

  let days: Day[] = []
  let loading = 0
  // One key per booking: a repeated click or a retry after a lost answer cannot create a second one.
  let key = crypto.randomUUID()

  const value = (name: string) => String(new FormData(form).get(name) ?? '')
  const chosenQuest = () => page.quests.find((quest) => quest.id === Number(value('quest')))

  const choose = (name: string, wanted: string) => {
    for (const input of form.querySelectorAll<HTMLInputElement>(`input[name="${name}"]`)) {
      input.checked = input.value === wanted && !input.disabled
    }
  }

  const showError = (field: Field, message: string) => {
    find(`#error-${field}`).textContent = message
    for (const input of form.querySelectorAll(`[name="${field}"]`)) {
      if (message) input.setAttribute('aria-invalid', 'true')
      else input.removeAttribute('aria-invalid')
    }
  }

  const showSummary = () => {
    const quest = chosenQuest()
    const date = value('date')
    const time = value('time')
    const players = Number(value('players'))
    find('[data-summary-quest]').textContent = quest?.name ?? text('choose_quest')
    find('[data-summary-time]').textContent = [
      date && time ? `${fullDate(date)}, ${time}` : text('choose_time'),
      ...(players ? [text('players', { count: players })] : []),
    ].join('. ')

    const rows = find('[data-summary-price]')
    rows.replaceChildren()
    if (!quest) return
    const price = calculatePrice(page.pricing, quest.price, date, players, savedCode() !== '')
    const row = (name: string, sum: string, total = false) =>
      create('div', { className: total ? 'sheet__total' : '' }, create('dt', {}, text(name)), create('dd', {}, sum))
    rows.append(row('base', money(price.base)))
    if (price.extraPlayers) rows.append(row('extra', `+ ${money(price.extraPlayers)}`))
    if (price.weekend) rows.append(row('weekend', `+ ${money(price.weekend)}`))
    if (price.discount) rows.append(row('discount', `− ${money(price.discount)}`))
    rows.append(row('total', money(price.total), true))
  }

  const showTimes = () => {
    const day = days.find((item) => item.date === value('date'))
    timeList.replaceChildren(
      ...(day?.times ?? []).map(({ time, free }) =>
        create(
          'label',
          {},
          create('input', { type: 'radio', name: 'time', value: time, disabled: !free }),
          create('span', {}, time),
        ),
      ),
    )
  }

  const showDays = () => {
    dayList.replaceChildren(
      ...days.map(({ date, times }) => {
        const input = create('input', { type: 'radio', name: 'date', value: date })
        input.disabled = !times.some((slot) => slot.free)
        input.setAttribute('aria-label', fullDate(date))
        const label = create(
          'span',
          {},
          create('small', {}, shortWeekday(date)),
          create('b', {}, dayOfMonth(date)),
          create('small', {}, shortMonth(date)),
        )
        return create('label', { className: isWeekend(date) ? 'is-weekend' : '' }, input, label)
      }),
    )
  }

  const showDaysState = (message: string, retry = false) => {
    whenState.replaceChildren(message)
    if (retry) {
      const button = create('button', { type: 'button', className: 'text-button' }, text('retry'))
      button.addEventListener('click', () => void refreshDays())
      whenState.append(' ', button)
    }
    when.toggleAttribute('data-empty', message !== '')
  }

  /** Loads the calendar of the chosen quest and keeps the chosen date and time if they are still free. */
  const refreshDays = async (date = value('date'), time = value('time')) => {
    const quest = chosenQuest()
    if (!quest) return
    const thisLoad = ++loading
    when.hidden = false
    if (days.length === 0) showDaysState(text('loading'))
    try {
      const loaded = await loadDays(quest.id)
      if (thisLoad !== loading) return
      days = loaded
      const firstFree = days.find((day) => day.times.some((slot) => slot.free))
      showDaysState(firstFree ? '' : text('no_times'))
      showDays()
      choose('date', date)
      if (!value('date')) choose('date', firstFree?.date ?? '')
      showTimes()
      choose('time', time)
      const chosenDay = dayList.querySelector<HTMLElement>('label:has(:checked)')
      if (chosenDay) dayList.scrollLeft = chosenDay.offsetLeft - dayList.offsetLeft - 60
    } catch {
      if (thisLoad !== loading) return
      days = []
      showDays()
      showTimes()
      showDaysState(text('load_failed'), true)
    }
    showSummary()
  }

  const allowPlayers = () => {
    const quest = chosenQuest()
    for (const input of form.querySelectorAll<HTMLInputElement>('input[name=players]')) {
      const number = Number(input.value)
      input.disabled = quest !== undefined && (number < quest.minPlayers || number > quest.maxPlayers)
      if (input.disabled) input.checked = false
    }
  }

  const findErrors = (): Field[] => {
    const isCorrect: Record<Field, boolean> = {
      quest: value('quest') !== '',
      players: value('players') !== '',
      time: value('date') !== '' && value('time') !== '',
      name: isName(value('name')),
      phone: isPhone(value('phone')),
    }
    return FIELDS.filter((field) => !isCorrect[field])
  }

  const showErrors = (fields: Field[]) => {
    for (const field of FIELDS) showError(field, fields.includes(field) ? text(`error_${field}`) : '')
    const first = fields[0]
    if (!first) return
    const input =
      form.querySelector<HTMLElement>(`[name="${first}"]:not(:disabled)`) ??
      form.querySelector<HTMLElement>('[name="quest"]')
    input?.focus()
  }

  const showReceipt = (booking: Booking) => {
    const fact = (name: string, content: string) => create('div', {}, create('dt', {}, name), create('dd', {}, content))
    find('[data-receipt-title]').textContent = page.quests.find((quest) => quest.id === booking.quest)?.name ?? ''
    find('[data-receipt-facts]').replaceChildren(
      fact(text('number'), booking.number),
      fact(text('when'), `${fullDate(booking.date)}, ${booking.time}`),
      fact(text('team'), String(booking.players)),
      fact(text('total'), money(booking.total)),
    )
    form.hidden = true
    receipt.hidden = false
    receipt.focus({ preventScroll: true })
    scrollToSection('#booking')
  }

  form.addEventListener('change', (event) => {
    const name = event.target instanceof HTMLInputElement ? event.target.name : ''
    if (name === 'quest') {
      days = []
      allowPlayers()
      void refreshDays()
    }
    if (name === 'date') showTimes()
    if (FIELDS.includes(name as Field)) showError(name as Field, '')
    formError.textContent = ''
    showSummary()
  })

  form.addEventListener('input', (event) => {
    const name = event.target instanceof HTMLInputElement ? event.target.name : ''
    if (name === 'name' || name === 'phone') showError(name, '')
  })

  form.addEventListener('submit', async (event) => {
    event.preventDefault()
    if (submit.disabled) return
    formError.textContent = ''
    const errors = findErrors()
    showErrors(errors)
    if (errors.length > 0) return

    const label = submit.textContent
    submit.disabled = true
    submit.textContent = text('sending')
    try {
      const booking = await sendBooking({
        key,
        quest: Number(value('quest')),
        date: value('date'),
        time: value('time'),
        players: Number(value('players')),
        name: value('name'),
        phone: value('phone'),
        language: page.language,
        code: savedCode(),
        website: value('website'),
      })
      key = crypto.randomUUID()
      showReceipt(booking)
    } catch (error) {
      const code = error instanceof ApiError ? error.code : 'network'
      if (code === 'invalid' && error instanceof ApiError) {
        showErrors(FIELDS.filter((field) => error.fields.includes(field)))
      } else if (code === 'taken') {
        await refreshDays()
        showErrors(['time'])
        showError('time', text('error_taken'))
      } else {
        formError.textContent = text(code === 'too_many' ? 'error_too_many' : 'error_network')
      }
    } finally {
      submit.disabled = false
      submit.textContent = label
    }
  })

  find('[data-booking-again]').addEventListener('click', () => {
    form.reset()
    days = []
    when.hidden = true
    receipt.hidden = true
    form.hidden = false
    allowPlayers()
    showSummary()
    find('input', form).focus()
  })

  showSummary()
  // The browser may restore the fields after a reload.
  allowPlayers()
  if (value('quest')) void refreshDays()

  return {
    open(quest, date, time) {
      receipt.hidden = true
      form.hidden = false
      if (Number(value('quest')) !== quest) days = []
      choose('quest', String(quest))
      showError('quest', '')
      allowPlayers()
      void refreshDays(date, time)
      form.querySelector<HTMLElement>('input[name=quest]:checked')?.focus({ preventScroll: true })
      scrollToSection('#booking')
    },
    choosePlayers(players) {
      choose('players', String(players))
      showSummary()
    },
    refreshPrice: showSummary,
  }
}
