/**
 * Compress homepage/product image sources in place so Vite emits small assets.
 * Run: node scripts/optimize-images.mjs
 */
import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import sharp from 'sharp';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');

const jobs = [
    { dir: 'resources/js/vrx/assets/images/about', maxWidth: 1100, quality: 70 },
    { dir: 'resources/js/vrx/assets/images/suite', maxWidth: 960, quality: 68 },
    { dir: 'resources/js/vrx/assets/images/blog', maxWidth: 960, quality: 70 },
    { dir: 'resources/js/vrx/assets/images/clients', maxWidth: 280, quality: 78 },
    { dir: 'resources/js/vrx/assets/images/products', maxWidth: 1100, quality: 70 },
    { dir: 'public/images', maxWidth: 320, quality: 80, only: ['bynnas-logo.png', 'bynnas-logo-full.png'] },
];

async function walk(dir) {
    const entries = await fs.readdir(dir, { withFileTypes: true });
    const files = [];
    for (const entry of entries) {
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) files.push(...(await walk(full)));
        else files.push(full);
    }
    return files;
}

async function optimizeFile(filePath, { maxWidth, quality }) {
    const ext = path.extname(filePath).toLowerCase();
    if (!['.jpg', '.jpeg', '.png', '.webp'].includes(ext)) return null;

    const input = await fs.readFile(filePath);
    const before = input.length;

    let pipeline = sharp(input, { failOn: 'none' }).rotate().resize({
        width: maxWidth,
        withoutEnlargement: true,
        fit: 'inside',
    });

    let output;
    if (ext === '.png') {
        // Prefer WebP-quality compression rewritten as PNG when possible;
        // for logos/UI keep alpha with strong PNG compression.
        const pngOut = await pipeline.clone().png({ compressionLevel: 9, quality, effort: 10 }).toBuffer();
        const webpProbe = await pipeline.clone().webp({ quality, alphaQuality: 80, effort: 6 }).toBuffer();
        // Keep PNG container for import paths; use the smaller of solid PNG passes.
        // If webp probe is much smaller, re-encode PNG more aggressively from resized buffer.
        output = pngOut;
        if (webpProbe.length < pngOut.length * 0.75) {
            output = await sharp(await pipeline.clone().toBuffer())
                .png({ compressionLevel: 9, palette: true, quality: Math.min(quality, 70), effort: 10 })
                .toBuffer();
            if (output.length > pngOut.length) output = pngOut;
        }
    } else if (ext === '.webp') {
        output = await pipeline.webp({ quality, effort: 6 }).toBuffer();
    } else {
        output = await pipeline.jpeg({ quality, mozjpeg: true }).toBuffer();
    }

    if (output.length >= before) {
        return { file: filePath, before, after: before, skipped: true };
    }

    await fs.writeFile(filePath, output);
    return { file: filePath, before, after: output.length, skipped: false };
}

async function main() {
    const results = [];

    for (const job of jobs) {
        const abs = path.join(root, job.dir);
        let files;
        try {
            files = await walk(abs);
        } catch {
            continue;
        }

        if (job.only?.length) {
            files = files.filter((f) => job.only.includes(path.basename(f)));
        }

        for (const file of files) {
            try {
                const result = await optimizeFile(file, job);
                if (result) results.push(result);
            } catch (error) {
                console.error('Failed', file, error.message);
            }
        }
    }

    const heroSrc = path.join(root, 'resources/js/vrx/assets/images/about/team-collab.jpg');
    const heroOut = path.join(root, 'public/images/hero.jpg');
    await sharp(heroSrc)
        .rotate()
        .resize({ width: 1600, withoutEnlargement: true, fit: 'inside' })
        .jpeg({ quality: 68, mozjpeg: true })
        .toFile(heroOut);

    const heroStat = await fs.stat(heroOut);
    results.push({ file: heroOut, before: 0, after: heroStat.size, skipped: false, note: 'hero preload' });

    const saved = results.reduce((sum, r) => sum + Math.max(0, r.before - r.after), 0);
    for (const r of results) {
        const name = path.relative(root, r.file);
        const kb = (n) => `${(n / 1024).toFixed(1)}KB`;
        if (r.note) console.log(`${name}: ${kb(r.after)} (${r.note})`);
        else if (r.skipped) console.log(`${name}: kept ${kb(r.before)}`);
        else console.log(`${name}: ${kb(r.before)} → ${kb(r.after)}`);
    }
    console.log(`Saved ~${(saved / 1024 / 1024).toFixed(2)} MB`);
}

main().catch((error) => {
    console.error(error);
    process.exit(1);
});
