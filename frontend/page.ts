/** Data the server puts into the page, and small helpers around it. */

export interface Quest {
  id: number
  name: string
  difficulty: string
  minPlayers: number
  maxPlayers: number
  age: number
  price: number
}

export interface PricingRules {
  includedPlayers: number
  extraPlayer: number
  weekend: number
  codeDiscountPercent: number
}

interface PageData {
  language: 'uk' | 'en'
  texts: Record<string, string>
  pricing: PricingRules
  quests: Quest[]
}

export const page = JSON.parse(document.querySelector('#page-data')?.textContent ?? '{}') as PageData

/** A text in the language of the page; `{name}` is replaced with a value. */
export function text(key: string, values: Record<string, string | number> = {}): string {
  return (page.texts[key] ?? key).replace(/\{(\w+)\}/g, (_, name: string) => String(values[name] ?? ''))
}

export const money = (sum: number): string => text('money', { sum })

/** Finds an element that must be in the template; a missing one is a mistake in the markup. */
export function find<T extends Element = HTMLElement>(selector: string, root: ParentNode = document): T {
  const element = root.querySelector<T>(selector)
  if (!element) throw new Error(`No ${selector} on the page`)
  return element
}

export function create<K extends keyof HTMLElementTagNameMap>(
  tag: K,
  properties: Partial<HTMLElementTagNameMap[K]> = {},
  ...children: (Node | string)[]
): HTMLElementTagNameMap[K] {
  const element = Object.assign(document.createElement(tag), properties)
  element.append(...children)
  return element
}

export const prefersCalm = (): boolean => matchMedia('(prefers-reduced-motion: reduce)').matches

export function scrollToSection(selector: string): void {
  find(selector).scrollIntoView({ behavior: prefersCalm() ? 'auto' : 'smooth' })
}
