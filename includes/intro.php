<?php
/**
 * ABRA TECH — First-Visit Cinematic 3D Intro Overlay
 * Plays once per browser (localStorage: abratech-intro-seen).
 */
$introItems = [
    ['src' => asset('img/hero/showcase-ps5.webp') . '?v=3',     'alt' => 'PlayStation 5 Slim', 'cls' => 'icard--1'],
    ['src' => asset('img/hero/showcase-laptop.webp') . '?v=3',  'alt' => 'MacBook Pro 14',     'cls' => 'icard--2'],
    ['src' => asset('img/hero/showcase-tv.webp') . '?v=3',      'alt' => 'LG OLED evo TV',     'cls' => 'icard--3'],
    ['src' => asset('img/hero/showcase-watch.webp') . '?v=3',   'alt' => 'Watch Ultra 2',      'cls' => 'icard--4'],
    ['src' => asset('img/hero/showcase-headset.webp') . '?v=3', 'alt' => 'HyperX Cloud III',   'cls' => 'icard--5'],
];
?>
<div class="cin-intro" id="cinIntro" role="dialog" aria-modal="true" aria-label="ABRA TECH intro">
  <!-- Ambient radial glow & diagonal motion-graphics speed lines -->
  <div class="cin-intro__bg" aria-hidden="true"></div>
  <div class="cin-streaks" aria-hidden="true">
    <span class="cin-streak cin-streak--1"></span>
    <span class="cin-streak cin-streak--2"></span>
    <span class="cin-streak cin-streak--3"></span>
    <span class="cin-streak cin-streak--4"></span>
    <span class="cin-streak cin-streak--5"></span>
  </div>

  <!-- Skip Button -->
  <button type="button" class="cin-skip" id="cinIntroSkip" aria-label="Skip intro">
    <span data-i18n="intro_skip">Skip</span>
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </button>

  <!-- Stage 1: Fast Logo Blur Flash -->
  <div class="cin-logo-flash" aria-hidden="true">
    <div class="cin-logo-flash__ring"></div>
    <svg class="cin-logo-flash__chip" viewBox="0 0 64 64" width="96" height="96">
      <defs>
        <linearGradient id="introChipG1" x1="8" y1="6" x2="56" y2="58" gradientUnits="userSpaceOnUse">
          <stop offset="0" stop-color="#FFE07D"/>
          <stop offset="0.48" stop-color="#FF8A1E"/>
          <stop offset="1" stop-color="#E55800"/>
        </linearGradient>
      </defs>
      <circle cx="32" cy="32" r="32" fill="url(#introChipG1)"/>
      <g fill="none" stroke="#110B04" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round">
        <rect x="20" y="20" width="24" height="24" rx="5.5"/>
        <path d="M27 12v8M37 12v8M27 44v8M37 44v8M12 27h8M12 37h8M44 27h8M44 37h8"/>
      </g>
      <rect x="27" y="27" width="10" height="10" rx="2.2" fill="#110B04"/>
    </svg>
  </div>

  <!-- Stage 2: Rapid 3D Hardware Showcase Parade -->
  <div class="cin-parade" aria-hidden="true">
    <svg class="cin-arc-svg" viewBox="0 0 600 600" fill="none">
      <circle class="cin-arc cin-arc--1" cx="300" cy="300" r="230" stroke="url(#introArcG)" stroke-width="3" stroke-linecap="round" stroke-dasharray="280 1200"/>
      <circle class="cin-arc cin-arc--2" cx="300" cy="300" r="260" stroke="rgba(255,255,255,0.28)" stroke-width="2" stroke-linecap="round" stroke-dasharray="160 1400"/>
      <defs>
        <linearGradient id="introArcG" x1="0" y1="0" x2="600" y2="600">
          <stop offset="0" stop-color="#FFD24C"/>
          <stop offset="0.5" stop-color="#FF7A00"/>
          <stop offset="1" stop-color="#38BDD0"/>
        </linearGradient>
      </defs>
    </svg>
    <?php foreach ($introItems as $item): ?>
      <div class="icard <?= h($item['cls']) ?>">
        <div class="icard__glow"></div>
        <img src="<?= h($item['src']) ?>" alt="<?= h($item['alt']) ?>" fetchpriority="high" decoding="sync">
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Stage 3: Radial Dot Matrix Burst -->
  <div class="cin-dots" aria-hidden="true">
    <?php for ($r = 0; $r < 7; $r++): for ($c = 0; $c < 7; $c++):
      $dist = hypot($r - 3, $c - 3);
      $isWarm = (($r + $c) % 2 === 0);
    ?>
      <span class="cin-dot <?= $isWarm ? 'cin-dot--warm' : '' ?>" style="--d: <?= number_format($dist * 0.055, 3, '.', '') ?>s;"></span>
    <?php endfor; endfor; ?>
  </div>

  <!-- Stage 4: Final Kinetic Logo + Yahoo!-Inspired Wordmark Reveal -->
  <div class="cin-finale">
    <div class="cin-finale__chip">
      <div class="cin-finale__pulse"></div>
      <svg viewBox="0 0 64 64" width="76" height="76" aria-hidden="true">
        <defs>
          <linearGradient id="introChipG2" x1="8" y1="6" x2="56" y2="58" gradientUnits="userSpaceOnUse">
            <stop offset="0" stop-color="#FFE07D"/>
            <stop offset="0.48" stop-color="#FF8A1E"/>
            <stop offset="1" stop-color="#E55800"/>
          </linearGradient>
        </defs>
        <circle cx="32" cy="32" r="32" fill="url(#introChipG2)"/>
        <g fill="none" stroke="#110B04" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round">
          <rect x="20" y="20" width="24" height="24" rx="5.5"/>
          <path d="M27 12v8M37 12v8M27 44v8M37 44v8M12 27h8M12 37h8M44 27h8M44 37h8"/>
        </g>
        <rect x="27" y="27" width="10" height="10" rx="2.2" fill="#110B04"/>
      </svg>
    </div>

    <div class="cin-word" aria-label="ABRATECH">
      <span class="cw" style="--i:0">A</span>
      <span class="cw" style="--i:1">B</span>
      <span class="cw" style="--i:2">R</span>
      <span class="cw" style="--i:3">A</span>
      <span class="cw cw--accent" style="--i:4">T</span>
      <span class="cw cw--accent" style="--i:5">E</span>
      <span class="cw cw--accent" style="--i:6">C</span>
      <span class="cw cw--accent" style="--i:7">H</span>
      <span class="cw cw--bang" style="--i:8">!</span>
    </div>

    <div class="cin-underline" aria-hidden="true"><span></span></div>
    <p class="cin-sub" data-i18n="intro_subtitle">The Future of Technology</p>
  </div>
</div>
