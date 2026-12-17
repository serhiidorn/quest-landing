<?php

use function Archive\e;

$s = $t['scene'];
$mark = static function (string $clue, int $left) use ($t): string {
    [$first, $second] = $t['code']['clues'][$clue]['mark'];

    return '<tspan>' . e($first) . '</tspan><tspan x="' . $left . '" dy="1.05em">' . e($second) . '</tspan>';
};
?>
<svg class="scene" viewBox="0 0 1000 900" role="img" aria-label="<?= e($t['hero']['scene']) ?>">
  <defs>
    <linearGradient id="board" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#dcb67c"/><stop offset="1" stop-color="#c2945a"/></linearGradient>
    <linearGradient id="board-in" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e8c894"/><stop offset="1" stop-color="#d2a76c"/></linearGradient>
    <linearGradient id="brass" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e3c684"/><stop offset=".5" stop-color="#a97f3c"/><stop offset="1" stop-color="#6f4f20"/></linearGradient>
    <linearGradient id="steel" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#f3f5f6"/><stop offset=".5" stop-color="#8b9398"/><stop offset="1" stop-color="#d6dadc"/></linearGradient>
    <radialGradient id="wax" cx=".38" cy=".32" r=".8"><stop stop-color="#b32a3f"/><stop offset=".55" stop-color="#7d1428"/><stop offset="1" stop-color="#4d0a17"/></radialGradient>
    <filter id="soft" x="-.2" y="-.2" width="1.4" height="1.5"><feGaussianBlur stdDeviation="14"/></filter>
    <filter id="near" x="-.2" y="-.2" width="1.4" height="1.5"><feGaussianBlur stdDeviation="5"/></filter>
    <filter id="grain" x="0" y="0" width="1" height="1"><feTurbulence type="fractalNoise" baseFrequency=".8" numOctaves="2" seed="3"/><feColorMatrix values="0 0 0 0 .25  0 0 0 0 .15  0 0 0 0 .05  0 0 0 .34 -.1"/><feComposite in2="SourceGraphic" operator="in"/></filter>
    <g id="seal">
      <path d="M-6-78c32-6 50 10 66 28s26 40 14 66-20 44-48 56-58 6-80-12-30-44-26-72 38-60 74-66z" fill="#2c1a0a" opacity=".4" filter="url(#near)" transform="translate(5 11)"/>
      <path d="M-6-78c32-6 50 10 66 28s26 40 14 66-20 44-48 56-58 6-80-12-30-44-26-72 38-60 74-66z" fill="url(#wax)"/>
      <circle r="50" fill="#6a1022"/><path d="M-50 0a50 50 0 0 1 100 0" fill="none" stroke="#40070f" stroke-width="5"/><path d="M-50 0a50 50 0 0 0 100 0" fill="none" stroke="#c54a5d" stroke-width="4"/>
      <text y="17" text-anchor="middle" class="seal">395</text>
    </g>
  </defs>

  <!-- folder -->
  <g transform="rotate(5 500 450)">
    <path d="M96 96h858v772H96z" fill="#3a2410" opacity=".38" filter="url(#soft)" transform="translate(10 30)"/>
    <path d="M90 110q0-14 14-14h230l34-44h214l34 44h326q14 0 14 14v736q0 14-14 14H104q-14 0-14-14z" fill="url(#board)"/>
    <path d="M90 110q0-14 14-14h230l34-44h214l34 44h326q14 0 14 14v736q0 14-14 14H104q-14 0-14-14z" filter="url(#grain)"/>
    <text x="475" y="86" text-anchor="middle" class="tab"><?= e($s['tab']) ?></text>
    <path d="M112 124h822v714H112z" fill="url(#board-in)"/>
    <path d="M112 124h822" stroke="#8d6431" stroke-width="2" opacity=".6"/>
  </g>

  <!-- carbon copy under the report -->
  <g transform="translate(430 130) rotate(9)">
    <path d="M0 0h440v600H0z" fill="#3a2410" opacity=".3" filter="url(#near)" transform="translate(5 10)"/>
    <path d="M0 0h440v600H0z" fill="#e9dcd0"/>
  </g>
  <!-- report -->
  <g transform="translate(388 150) rotate(2.5)">
    <path d="M0 0h470v640H0z" fill="#3a2410" opacity=".34" filter="url(#near)" transform="translate(6 12)"/>
    <path d="M0 0h470v598l-42 42H0z" fill="#fbfaf6"/>
    <path d="M470 598h-42v42z" fill="#d9d3c6"/>
    <g class="typed">
      <text x="230" y="62" class="typed__title"><?= e($s['report']) ?></text>
      <text x="230" y="90"><?= e($s['place']) ?></text>
      <text x="230" y="118"><?= e($s['date']) ?></text>
      <text x="40" y="424"><?= e($s['lines'][0]) ?></text>
      <text x="40" y="452"><?= e($s['lines'][1]) ?></text>
      <text x="40" y="480"><?= e($s['lines'][2]) ?></text>
      <text x="40" y="508"><?= e($s['lines'][3]) ?></text>
      <text x="40" y="552"><?= e($s['clock']) ?></text>
      <text x="40" y="582"><?= e($s['time']) ?></text>
    </g>
    <path d="M92 565h142v24H92z" fill="#1d1a18"/>
    <path d="M244 537h104v22H244z" fill="#1d1a18"/>
  </g>

  <!-- photograph -->
  <g transform="translate(150 216) rotate(-7)">
    <path d="M0 0h424v372H0z" fill="#2c1a0a" opacity=".42" filter="url(#near)" transform="translate(6 14)"/>
    <path d="M0 0h424v372H0z" fill="#f6f2e8"/>
    <image href="/art/148.svg" x="22" y="22" width="380" height="300"/>
    <text x="24" y="353" class="caption"><?= e($s['caption']) ?></text>
  </g>

  <!-- paper clip -->
  <g transform="translate(356 168) rotate(-12)" fill="none" stroke-linecap="round">
    <path d="M10 92V24a17 17 0 0 1 34 0v84a25 25 0 0 1-50 0V34" stroke="#2c1a0a" stroke-opacity=".3" stroke-width="7" transform="translate(4 5)"/>
    <path d="M10 92V24a17 17 0 0 1 34 0v84a25 25 0 0 1-50 0V34" stroke="url(#steel)" stroke-width="7"/>
  </g>

  <!-- key with a tag -->
  <g transform="translate(222 786) rotate(-7) scale(.9)">
    <g fill="#2c1a0a" opacity=".35" filter="url(#near)" transform="translate(5 12)"><circle r="42" fill="none" stroke="#2c1a0a" stroke-width="24"/><path d="M40-9h240v18H40z"/></g>
    <path fill-rule="evenodd" d="M0-54a54 54 0 0 1 51 37h14v-9h14v17h190v-9h12v36h-12v-9h-10v42h-18V31h-12v21h-18V9H79v17H65v-9H51A54 54 0 1 1 0-54zm0 24a30 30 0 1 0 0 60 30 30 0 0 0 0-60z" fill="url(#brass)"/>
    <path d="M79-5h190" stroke="#f4dfab" stroke-width="3" opacity=".75"/>
    <path d="M-34 0q-60-8-94 22" fill="none" stroke="#7d1428" stroke-width="5"/>
  </g>
  <g transform="translate(40 776) rotate(9)">
    <path d="M0 22L24 0h132v84H24L0 62z" fill="#2c1a0a" opacity=".36" filter="url(#near)" transform="translate(4 9)"/>
    <path d="M0 22L24 0h132v84H24L0 62z" fill="#f6f2e8"/>
    <circle cx="24" cy="42" r="8" fill="#b88a4f"/>
    <text x="92" y="56" text-anchor="middle" class="tag">№ 7</text>
  </g>

  <circle data-lamp-rest cx="416" cy="388" r="1" fill="none"/>

  <!-- wax seal -->
  <use href="#seal" x="800" y="740"/>
</svg>

<div class="lamp" data-lamp aria-hidden="true">
  <svg class="lamp__marks" viewBox="0 0 1000 900" data-lamp-marks>
    <g fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round">
      <g transform="translate(150 216) rotate(-7)">
        <g transform="translate(22 22)">
          <path d="M161 170a7 7 0 1 1 0 .1M148 200q0-15 13-15t13 15z" fill="currentColor" stroke="none"/>
          <path d="M128 148q32-16 66 2t2 62q-34 14-68-2t0-62z"/>
          <path d="M204 140l62-54M204 140l4-18M204 140l19-3"/>
        </g>
        <text x="216" y="84" class="ink"><?= e($s['here']) ?></text>
      </g>
      <g transform="translate(388 150) rotate(2.5)">
        <path d="M84 612q70 16 150-4"/>
        <text x="92" y="588" class="ink">23:07</text>
        <text x="356" y="556" class="ink ink--small"><?= e($s['on_purpose']) ?></text>
        <text x="232" y="196" class="ink ink--clue" data-clue="report"><?= $mark('report', 232) ?></text>
      </g>
      <text x="146" y="162" class="ink ink--clue" transform="rotate(4 146 162)" data-clue="photo"><?= $mark('photo', 146) ?></text>
      <text x="150" y="664" class="ink ink--clue" transform="rotate(-6 150 664)" data-clue="key"><?= $mark('key', 150) ?></text>
    </g>
    <image href="/fingerprint.svg" x="640" y="440" width="150" height="196" transform="rotate(18 700 530)"/>
    <image href="/fingerprint.svg" x="84" y="330" width="92" height="120" transform="rotate(-20 130 390)"/>
  </svg>
</div>
