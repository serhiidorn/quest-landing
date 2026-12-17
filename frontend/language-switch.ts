/** The other language opens at the same section: both versions use the same section ids. */
export function mountLanguageSwitch(): void {
  const sections = [...document.querySelectorAll<HTMLElement>('main > section[id]')]
  for (const link of document.querySelectorAll<HTMLAnchorElement>('[data-language-switch]')) {
    link.addEventListener('click', () => {
      const middle = innerHeight / 2
      const current = sections.findLast((section) => section.getBoundingClientRect().top < middle)
      link.hash = current?.id ?? ''
    })
  }
}
