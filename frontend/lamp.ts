import { find, prefersCalm } from './page'

/**
 * Ultraviolet lamp: a round window that moves over the folder and shows the marks hidden on it.
 *
 * The window and its content move in opposite directions, so the marks stay in place while the light travels.
 * Only `transform` changes on each frame, the browser repaints nothing.
 * The lamp never leaves the folder: text and buttons of the page stay uncovered.
 */

interface Point {
  x: number
  y: number
}

/** Share of the remaining way covered per millisecond, so the speed is the same on 30, 60 and 120 Hz screens. */
const FOLLOW_RATE = 0.015
const SETTLED = 0.3
/** The lamp sits above the finger, otherwise the hand covers what it shows. */
const FINGER_OFFSET = 84
/** How long a clue must stay in the light to count as found. */
const READING_TIME = 450

export function mountLamp(stage: HTMLElement, toggle: HTMLButtonElement, onClue: (id: string) => void): void {
  const lamp = find('[data-lamp]', stage)
  const marks = find<SVGSVGElement>('[data-lamp-marks]', stage)
  const rest = find<SVGElement>('[data-lamp-rest]', stage)
  const clues = [...marks.querySelectorAll<SVGGraphicsElement>('[data-clue]')]

  const current: Point = { x: 0, y: 0 }
  let target: Point = { x: 0, y: 0 }
  let cluePoints = new Map<string, Point>()
  let radius = 0
  let frame = 0
  let lastTime = 0
  let moved = false
  let litClue = ''
  let reading = 0

  const pointOnStage = (clientX: number, clientY: number): Point => {
    const box = stage.getBoundingClientRect()
    return { x: clientX - box.left, y: clientY - box.top }
  }

  const centerOf = (element: Element): Point => {
    const box = element.getBoundingClientRect()
    return pointOnStage(box.left + box.width / 2, box.top + box.height / 2)
  }

  const draw = () => {
    const left = current.x - radius
    const top = current.y - radius
    lamp.style.transform = `translate3d(${left}px, ${top}px, 0)`
    marks.style.transform = `translate3d(${-left}px, ${-top}px, 0)`
  }

  const noticeClue = () => {
    const isOn = stage.hasAttribute('data-lamp-on')
    const near = [...cluePoints].find(([, p]) => Math.hypot(p.x - current.x, p.y - current.y) < radius * 0.6)
    const id = moved && isOn && near ? near[0] : ''
    if (id === litClue) return
    litClue = id
    clearTimeout(reading)
    if (id) reading = setTimeout(() => onClue(id), READING_TIME)
  }

  const step = (time: number) => {
    // On a busy device the frame can carry an earlier time than the event that started the movement.
    const share = 1 - Math.exp(-FOLLOW_RATE * Math.max(0, time - lastTime))
    lastTime = time
    const dx = target.x - current.x
    const dy = target.y - current.y
    const arrived = prefersCalm() || Math.hypot(dx, dy) < SETTLED
    current.x = arrived ? target.x : current.x + dx * share
    current.y = arrived ? target.y : current.y + dy * share
    draw()
    noticeClue()
    frame = arrived ? 0 : requestAnimationFrame(step)
  }

  const moveTo = (point: Point) => {
    target = { x: Math.max(point.x, radius * 0.7), y: Math.max(point.y, radius * 0.5) }
    if (frame) return
    lastTime = performance.now()
    frame = requestAnimationFrame(step)
  }

  const layout = () => {
    radius = lamp.offsetWidth / 2
    marks.style.width = `${stage.clientWidth}px`
    cluePoints = new Map(clues.map((clue) => [clue.dataset.clue ?? '', placeOnDrawing(clue)]))
    target = centerOf(rest)
    Object.assign(current, target)
    draw()
  }

  const setOn = (on: boolean) => {
    stage.toggleAttribute('data-lamp-on', on)
    toggle.textContent = (on ? toggle.dataset.labelOff : toggle.dataset.labelOn) ?? ''
  }

  stage.addEventListener('pointermove', (event) => {
    if (event.pointerType === 'touch') return
    moved = true
    moveTo(pointOnStage(event.clientX, event.clientY))
  })
  stage.addEventListener('pointerleave', (event) => {
    if (event.pointerType !== 'touch') moveTo(centerOf(rest))
  })

  // Passive listeners: the page keeps scrolling under the finger while the lamp follows it.
  const followFinger = (event: TouchEvent) => {
    const finger = event.touches[0]
    if (!finger) return
    moved = true
    moveTo(pointOnStage(finger.clientX, finger.clientY - FINGER_OFFSET))
  }
  stage.addEventListener('touchstart', followFinger, { passive: true })
  stage.addEventListener('touchmove', followFinger, { passive: true })

  toggle.addEventListener('click', () => setOn(!stage.hasAttribute('data-lamp-on')))

  new ResizeObserver(layout).observe(stage)
  toggle.hidden = false
  setOn(true)
}

/**
 * Centre of a mark inside the drawing, which covers the stage exactly.
 * Read from the SVG itself: boxes on the screen are smaller while the lamp is still opening.
 */
function placeOnDrawing(mark: SVGGraphicsElement): Point {
  const box = mark.getBBox()
  const { x, y } = new DOMPoint(box.x + box.width / 2, box.y + box.height / 2).matrixTransform(
    mark.getCTM() ?? undefined,
  )
  return { x, y }
}
