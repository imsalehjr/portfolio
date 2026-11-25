import sharp from 'sharp';

const src = 'assets-src/photos/saleh.png';
const out = 'public/assets/img';
const meta = await sharp(src).metadata();
const w = Math.round(meta.height * 0.8);
const portrait = sharp(src).extract({ left: Math.round((meta.width - w) / 2), top: 0, width: w, height: meta.height }).modulate({ brightness: 1.08 });
for (const width of [480, 640]) {
  await portrait.clone().resize({ width }).avif({ quality: 60 }).toFile(`${out}/saleh-${width}.avif`);
  await portrait.clone().resize({ width }).webp({ quality: 82 }).toFile(`${out}/saleh-${width}.webp`);
}
const face = Math.round(meta.width * 0.66);
const avatar = sharp(src).extract({ left: Math.round((meta.width - face) / 2), top: Math.round(meta.height * 0.04), width: face, height: face }).modulate({ brightness: 1.08 });
for (const size of [96, 192]) {
  await avatar.clone().resize(size, size).avif({ quality: 60 }).toFile(`${out}/saleh-avatar-${size}.avif`);
  await avatar.clone().resize(size, size).webp({ quality: 82 }).toFile(`${out}/saleh-avatar-${size}.webp`);
}
console.log('Photo done');

const extras = [
  { src: 'assets-src/photos/saleh-style.jpg', name: 'saleh-style', box: { left: 500, top: 640, width: 960, height: 1200 }, light: { brightness: 1.9, saturation: 1.05 }, gamma: 1.6 },
  { src: 'assets-src/photos/saleh-perfume.jpg', name: 'saleh-perfume', box: { left: 340, top: 560, width: 800, height: 1000 }, light: { brightness: 1.05 }, gamma: 1 },
];
for (const x of extras) {
  let img = sharp(x.src).rotate().extract(x.box).modulate(x.light);
  if (x.gamma !== 1) img = img.gamma(x.gamma);
  for (const width of [240, 400]) {
    await img.clone().resize({ width }).avif({ quality: 58 }).toFile(`${out}/${x.name}-${width}.avif`);
    await img.clone().resize({ width }).webp({ quality: 80 }).toFile(`${out}/${x.name}-${width}.webp`);
  }
}
console.log('Extra photos done');
