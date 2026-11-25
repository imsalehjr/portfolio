import sharp from 'sharp';
import { readdir, mkdir } from 'node:fs/promises';
import path from 'node:path';

const src = 'assets-src/screens';
const out = 'public/assets/img/work';
await mkdir(out, { recursive: true });

const files = (await readdir(src)).filter((f) => f.endsWith('.png'));
for (const file of files) {
  const name = path.basename(file, '.png');
  const widths = name.includes('mobile') ? [390, 780] : [640, 960, 1440];
  for (const w of widths) {
    const base = sharp(path.join(src, file)).resize({ width: w });
    await base.clone().avif({ quality: 55, effort: 6 }).toFile(`${out}/${name}-${w}.avif`);
    await base.clone().webp({ quality: 80 }).toFile(`${out}/${name}-${w}.webp`);
  }
  console.log(name);
}
