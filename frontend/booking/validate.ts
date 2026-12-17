/** Quick checks before sending. The server repeats them and has the last word. */

export const isName = (value: string): boolean => {
  const length = [...value.trim()].length
  return length >= 2 && length <= 60
}

export const isPhone = (value: string): boolean => {
  if (!/^[\d\s()+.-]+$/.test(value)) return false
  const digits = value.replace(/\D/g, '')
  if (/^0\d{9}$/.test(digits)) return true
  if (digits.startsWith('380')) return digits.length === 12
  return value.trim().startsWith('+') && /^[1-9]\d{9,14}$/.test(digits)
}
