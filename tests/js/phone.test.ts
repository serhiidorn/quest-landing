import { expect, test } from 'vitest'
import { isPhone } from '../../frontend/booking/validate'
import phones from '../phones.json'

test.each(phones.valid)('accepts %s', (phone) => expect(isPhone(phone)).toBe(true))
test.each(phones.invalid)('rejects "%s"', (phone) => expect(isPhone(phone)).toBe(false))
