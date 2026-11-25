import { build } from 'esbuild';
import { readFile, writeFile } from 'node:fs/promises';

const strip = async (file) => {
  const code = await readFile(file, 'utf8');
  await writeFile(file, code.replace(/\/\* @__PURE__ \*\/ /g, ''));
};

const js = { entryPoints: ['assets-src/ts/app.ts'], format: 'iife', target: 'es2020', legalComments: 'none' };
await build({ ...js, outfile: 'public/assets/js/app.js' });
await build({ ...js, minify: true, outfile: 'public/assets/js/app.min.js' });
await strip('public/assets/js/app.js');
const theme = { entryPoints: ['assets-src/ts/theme.ts'], format: 'iife', target: 'es2020', legalComments: 'none' };
await build({ ...theme, outfile: 'public/assets/js/theme.js' });
await build({ ...theme, minify: true, outfile: 'public/assets/js/theme.min.js' });

const css = { entryPoints: ['assets-src/css/app.css'], legalComments: 'none' };
await build({ ...css, outfile: 'public/assets/css/app.css' });
await build({ ...css, minify: true, outfile: 'public/assets/css/app.min.css' });

console.log('Build done');
