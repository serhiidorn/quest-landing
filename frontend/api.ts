export interface Slot {
  time: string
  free: boolean
}

export interface Day {
  date: string
  times: Slot[]
}

export interface BookingRequest {
  key: string
  quest: number
  date: string
  time: string
  players: number
  name: string
  phone: string
  language: string
  code: string
  website: string
}

export interface Booking {
  number: string
  quest: number
  date: string
  time: string
  players: number
  total: number
  discount: number
}

/** An answer of the server that is not a success. No answer at all is a TypeError from fetch. */
export class ApiError extends Error {
  readonly code: string
  readonly fields: string[]

  constructor(code: string, fields: string[] = []) {
    super(code)
    this.code = code
    this.fields = fields
  }
}

async function request<T>(path: string, options?: RequestInit): Promise<T> {
  const response = await fetch(path, options)
  const answer = await response.json().catch(() => ({ error: 'server' }))
  if (!response.ok) throw new ApiError(answer.error ?? 'server', answer.fields)
  return answer as T
}

const post = <T>(path: string, body: object): Promise<T> =>
  request<T>(path, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body),
  })

export const loadDays = async (quest: number): Promise<Day[]> =>
  (await request<{ days: Day[] }>(`/api/availability?quest=${quest}`)).days

export const checkCode = (code: string): Promise<{ discount: number }> => post('/api/code', { code })

export const sendBooking = (booking: BookingRequest): Promise<Booking> => post('/api/bookings', booking)
