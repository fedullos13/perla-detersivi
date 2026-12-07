// Ottimizza le immagini sorgente (src-img/) in WebP per il sito (assets/img/).
// Uso: npm run images
import sharp from 'sharp';
import { readdir } from 'node:fs/promises';
import path from 'node:path';

const SRC = 'src-img', OUT = 'assets/img';
const MAX = { default: 900, 'fibre': 1600, 'logo-perla': 320, 'banner-incanto-stellato': 2400 };

for (const f of await readdir(SRC)) {
  if (!/\.(png|webp|jpe?g)$/i.test(f)) continue;
  const name = f.replace(/\.[^.]+$/, '');
  const max = MAX[name] ?? MAX.default;
  let img = sharp(path.join(SRC, f));
  const meta = await img.metadata();
  if (meta.hasAlpha) img = sharp(await img.trim({ threshold: 1 }).toBuffer());
  const out = path.join(OUT, name + '.webp');
  const info = await img.resize({ width: max, height: max, fit: 'inside', withoutEnlargement: true })
    .webp({ quality: 82, alphaQuality: 90 }).toFile(out);
  console.log(out, info.width + 'x' + info.height, Math.round(info.size / 1024) + 'KB');
}
