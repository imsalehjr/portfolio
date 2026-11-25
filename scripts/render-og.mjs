import { chromium } from 'playwright';
import sharp from 'sharp';
import path from 'node:path';

const browser = await chromium.launch(process.env.CHROME_PATH ? { executablePath: process.env.CHROME_PATH } : {});
const page = await browser.newPage({ viewport: { width: 1200, height: 630 }, deviceScaleFactor: 1 });
await page.goto('file://' + path.resolve('scripts/og.html'));
await page.waitForTimeout(500);
const png = await page.screenshot({ type: 'png' });
await sharp(png).jpeg({ quality: 86, mozjpeg: true }).toFile('public/assets/img/og.jpg');

await browser.close();

const svg = await sharp('public/favicon.svg', { density: 600 });
await svg.clone().resize(180, 180, { fit: 'contain', background: '#f6f5f9' }).flatten({ background: '#f6f5f9' }).png().toFile('public/apple-touch-icon.png');
const ico32 = await svg.clone().resize(32, 32).png().toBuffer();
const header = Buffer.alloc(22);
header.writeUInt16LE(0, 0);
header.writeUInt16LE(1, 2);
header.writeUInt16LE(1, 4);
header.writeUInt8(32, 6);
header.writeUInt8(32, 7);
header.writeUInt8(0, 8);
header.writeUInt8(0, 9);
header.writeUInt16LE(1, 10);
header.writeUInt16LE(32, 12);
header.writeUInt32LE(ico32.length, 14);
header.writeUInt32LE(22, 18);
const { writeFile } = await import('node:fs/promises');
await writeFile('public/favicon.ico', Buffer.concat([header, ico32]));
console.log('OG image and icons done');
