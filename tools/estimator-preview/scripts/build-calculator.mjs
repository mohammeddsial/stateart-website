import {build} from 'esbuild';
import {copyFileSync} from 'node:fs';

const out='../../assets/calculator/';
await build({
  entryPoints:['calculator/Calculator.tsx'],bundle:true,minify:true,jsx:'automatic',
  outfile:out+'app.js',target:'es2022',legalComments:'inline',
  define:{'process.env.NODE_ENV':'"production"'},
});
copyFileSync('public/wordmark.svg',out+'wordmark.svg');
