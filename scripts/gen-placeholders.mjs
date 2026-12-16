/**
 * Generates elegant SVG placeholder artwork for the Hatimuh site.
 * Run with: node scripts/gen-placeholders.mjs
 */
import { mkdirSync, writeFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = dirname(fileURLToPath(import.meta.url));
const OUT = resolve(__dirname, '../public/assets/img');
mkdirSync(OUT, { recursive: true });

const PLUM = ['#1a0b23', '#2a1735', '#3d224c', '#532f67', '#6a3d83'];
const GOLD = ['#e3b13b', '#edc95c', '#f4df96', '#b47a25'];

const rand = (seed) => {
  let s = seed * 9301 + 49297;
  return () => {
    s = (s * 9301 + 49297) % 233280;
    return s / 233280;
  };
};

function svg(w, h, id, palette, seed, label = '') {
  const r = rand(seed);
  const blobs = [];
  for (let i = 0; i < 7; i++) {
    const cx = r() * w;
    const cy = r() * h;
    const rx = (0.12 + r() * 0.3) * w;
    const ry = (0.12 + r() * 0.3) * h;
    const c = palette[Math.floor(r() * palette.length)];
    const op = (0.25 + r() * 0.5).toFixed(2);
    blobs.push(
      `<ellipse cx="${cx.toFixed(0)}" cy="${cy.toFixed(0)}" rx="${rx.toFixed(0)}" ry="${ry.toFixed(0)}" fill="${c}" opacity="${op}" filter="url(#b${id})"/>`
    );
  }

  const rings = [];
  for (let i = 0; i < 3; i++) {
    const cx = r() * w;
    const cy = r() * h;
    const rr = (0.15 + r() * 0.35) * Math.min(w, h);
    rings.push(
      `<circle cx="${cx.toFixed(0)}" cy="${cy.toFixed(0)}" r="${rr.toFixed(0)}" fill="none" stroke="${GOLD[Math.floor(r() * GOLD.length)]}" stroke-width="1" opacity="0.18"/>`
    );
  }

  return `<svg xmlns="http://www.w3.org/2000/svg" width="${w}" height="${h}" viewBox="0 0 ${w} ${h}" role="img" aria-label="${label || 'Hatimuh photography'}">
  <defs>
    <filter id="b${id}" x="-30%" y="-30%" width="160%" height="160%">
      <feGaussianBlur stdDeviation="${Math.round(Math.min(w, h) / 9)}"/>
    </filter>
    <linearGradient id="g${id}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="${PLUM[0]}"/>
      <stop offset="55%" stop-color="${PLUM[2]}"/>
      <stop offset="100%" stop-color="${PLUM[1]}"/>
    </linearGradient>
    <radialGradient id="v${id}" cx="50%" cy="40%" r="75%">
      <stop offset="55%" stop-color="#000" stop-opacity="0"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.55"/>
    </radialGradient>
  </defs>
  <rect width="${w}" height="${h}" fill="url(#g${id})"/>
  ${blobs.join('\n  ')}
  ${rings.join('\n  ')}
  <rect width="${w}" height="${h}" fill="url(#v${id})"/>
</svg>
`;
}

const jobs = [
  ['hero-poster.svg', 1920, 1080, 11, [PLUM[1], PLUM[3], GOLD[0], PLUM[4]], 'Hatimuh — event photography'],
  ['og-image.svg', 1200, 630, 12, [PLUM[1], PLUM[4], GOLD[1], PLUM[3]], 'Hatimuh'],
  ['service-events.svg', 800, 1000, 21, [PLUM[3], GOLD[2], PLUM[2], GOLD[0]], 'Event photography'],
  ['service-birthday.svg', 800, 1000, 22, [GOLD[1], PLUM[4], PLUM[3], GOLD[3]], 'Birthday photography'],
  ['service-picnic.svg', 800, 1000, 23, [GOLD[0], GOLD[2], PLUM[3], PLUM[1]], 'Picnic photography'],
  ['service-tour.svg', 800, 1000, 24, [PLUM[4], PLUM[2], GOLD[1], PLUM[0]], 'Tour photography'],
  ['about-1.svg', 900, 1100, 31, [PLUM[2], GOLD[0], PLUM[4], GOLD[3]], 'Hatimuh studio'],
  ['about-2.svg', 700, 700, 32, [GOLD[2], PLUM[3], PLUM[1], GOLD[0]], 'Hatimuh team'],
  ['cta-veil.svg', 1400, 800, 41, [PLUM[1], PLUM[4], GOLD[0], PLUM[2]], 'Book Hatimuh'],
  ['about-story.svg', 1200, 900, 51, [PLUM[3], GOLD[1], PLUM[2], GOLD[2]], 'Our story'],
];

for (let i = 1; i <= 8; i++) {
  jobs.push([`gallery-${i}.svg`, 800, 1000, 100 + i, [PLUM[1 + (i % 4)], GOLD[i % 4], PLUM[2], GOLD[2]], `Gallery ${i}`]);
}
for (let i = 1; i <= 4; i++) {
  jobs.push([`avatar-${i}.svg`, 200, 200, 200 + i, [PLUM[2 + (i % 3)], GOLD[i % 4]], `Client ${i}`]);
}

for (const [name, w, h, seed, palette, label] of jobs) {
  writeFileSync(resolve(OUT, name), svg(w, h, seed, palette, seed, label), 'utf8');
}

console.log(`Generated ${jobs.length} placeholder images in ${OUT}`);
