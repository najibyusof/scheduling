import { readdirSync, readFileSync, unlinkSync, existsSync } from 'node:fs';
import { join } from 'node:path';

const buildDir = join(process.cwd(), 'public', 'build');
const assetsDir = join(buildDir, 'assets');
const manifestPath = join(buildDir, 'manifest.json');

if (!existsSync(assetsDir) || !existsSync(manifestPath)) {
    process.exit(0);
}

const manifest = JSON.parse(readFileSync(manifestPath, 'utf8'));
const used = new Set();
const collect = (item) => {
    if (!item) return;
    if (typeof item === 'string') {
        used.add(item.replace(/^\//, ''));
        return;
    }
    if (Array.isArray(item)) {
        item.forEach(collect);
        return;
    }
    if (item.file) used.add(item.file);
    if (item.css) item.css.forEach((f) => used.add(f));
    if (item.assets) item.assets.forEach((f) => used.add(f));
    if (item.imports) item.imports.forEach(collect);
};
Object.values(manifest).forEach(collect);

let removed = 0;
for (const name of readdirSync(assetsDir)) {
    const rel = `assets/${name}`;
    if (!used.has(rel)) {
        unlinkSync(join(assetsDir, name));
        removed++;
    }
}

console.log(`Cleaned ${removed} old build asset(s).`);
