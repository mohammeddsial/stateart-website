import {copyFileSync, mkdirSync, readFileSync, readdirSync, writeFileSync} from 'node:fs';
import {createHash} from 'node:crypto';

// Export the calculator's brand icons with the estimator for an independent install.
mkdirSync('out/icons',{recursive:true});
for(const name of ['icon-192.png','icon-512.png','maskable-512.png','apple-touch-icon.png']){
  copyFileSync('../../assets/calculator/icons/'+name,'out/icons/'+name);
}
const files=readdirSync('out',{recursive:true}).map(f=>f.replaceAll('\\','/'))
  .filter(f=>/^(?:_next\/static\/.+\.(?:js|css|woff2)|icons\/.+\.png|manifest\.webmanifest|wordmark\.svg|jost-light\.woff2)$/.test(f)).sort();
const digest=createHash('sha256');
for(const file of ['index.html',...files])digest.update(file).update(readFileSync('out/'+file));
const worker=readFileSync('scripts/worker.js','utf8');
const version=digest.update(worker).digest('hex').slice(0,16);
writeFileSync('out/sw.js','const version='+JSON.stringify(version)+', files='+JSON.stringify(['./',...files])+';\n'+worker);
