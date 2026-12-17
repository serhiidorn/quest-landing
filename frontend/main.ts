import './styles/main.css'
import { mountBooking } from './booking/form'
import { mountCodeGame } from './code-game'
import { mountFilter } from './filter'
import { mountLanguageSwitch } from './language-switch'
import { find } from './page'
import { mountQuestDialogs } from './quest-dialogs'

const booking = mountBooking()
mountCodeGame(booking.refreshPrice)
mountFilter(booking.choosePlayers)
mountQuestDialogs(booking)
mountLanguageSwitch()

const menu = find('#menu')
menu.addEventListener('click', (event) => {
  if (event.target instanceof HTMLAnchorElement && menu.matches(':popover-open')) menu.hidePopover()
})
