import { page, text } from '../page'

const locale = page.language === 'uk' ? 'uk-UA' : 'en-GB'
const format = (options: Intl.DateTimeFormatOptions) => new Intl.DateTimeFormat(locale, { timeZone: 'UTC', ...options })

const weekday = format({ weekday: 'short' })
const monthName = format({ month: 'short' })
const month = format({ day: 'numeric', month: 'long' })
const full = format({ weekday: 'long', day: 'numeric', month: 'long' })
/** Today in Lviv, wherever the visitor is. */
const today = new Intl.DateTimeFormat('en-CA', { timeZone: 'Europe/Kyiv' }).format(new Date())

const toDate = (date: string) => new Date(`${date}T12:00:00Z`)
const daysFromToday = (date: string) => Math.round((toDate(date).getTime() - toDate(today).getTime()) / 86_400_000)

export const isWeekend = (date: string): boolean => [0, 6].includes(toDate(date).getUTCDay())
export const shortMonth = (date: string): string => monthName.format(toDate(date))
export const dayOfMonth = (date: string): string => String(toDate(date).getUTCDate())
export const shortWeekday = (date: string): string => weekday.format(toDate(date))
export const fullDate = (date: string): string => full.format(toDate(date))

/** "today", "tomorrow" or "19 December" */
export function nearDate(date: string): string {
  const days = daysFromToday(date)
  return days === 0 ? text('today') : days === 1 ? text('tomorrow') : month.format(toDate(date))
}
