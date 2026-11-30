import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import sharp from 'sharp';
import pngToIco from 'png-to-ico';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const src = path.join(root, 'public/images/bynnas-logo.png');
const outDir = path.join(root, 'public');
const transparent = { r: 0, g: 0, b: 0, alpha: 0 };
const solidDark = { r: 2, g: 6, b: 23, alpha: 1 };

/**
 * Keep only the colorful mark. Remove dark/neutral plate (black or near-black)
 * without eating the deep blue parts of the logo.
 */
async function extractMark(inputPath) {
    const { data, info } = await sharp(inputPath)
        .ensureAlpha()
        .raw()
        .toBuffer({ resolveWithObject: true });

    for (let i = 0; i < data.length; i += 4) {
        const r = data[i];
        const g = data[i + 1];
        const b = data[i + 2];
        const a = data[i + 3];
        const max = Math.max(r, g, b);
        const min = Math.min(r, g, b);
        const sat = max === 0 ? 0 : (max - min) / max;
        const luma = 0.2126 * r + 0.7152 * g + 0.0722 * b;

        // Plate / empty canvas: dark and not colorful
        const isPlate = a < 8 || (luma < 48 && sat < 0.28) || (luma < 22 && sat < 0.45);
        if (isPlate) {
            data[i + 3] = 0;
            continue;
        }

        // Soften only the very edge of leftover plate dust
        if (luma < 55 && sat < 0.35) {
            data[i + 3] = Math.min(a, Math.round(((sat - 0.18) / 0.17) * 255));
        }
    }

    // Trim to the visible mark, then harden alpha for crisp tab edges
    const cut = await sharp(data, {
        raw: { width: info.width, height: info.height, channels: 4 },
    })
        .trim({ threshold: 8 })
        .ensureAlpha()
        .raw()
        .toBuffer({ resolveWithObject: true });

    for (let i = 0; i < cut.data.length; i += 4) {
        const a = cut.data[i + 3];
        // Hard edges for tiny favicons — no frosted plate
        cut.data[i + 3] = a < 96 ? 0 : 255;
    }

    return sharp(cut.data, {
        raw: { width: cut.info.width, height: cut.info.height, channels: 4 },
    })
        .png()
        .toBuffer();
}

async function hardenAlpha(buffer, cutoff = 96) {
    const { data, info } = await sharp(buffer).ensureAlpha().raw().toBuffer({ resolveWithObject: true });
    for (let i = 3; i < data.length; i += 4) {
        data[i] = data[i] < cutoff ? 0 : 255;
    }
    return sharp(data, {
        raw: { width: info.width, height: info.height, channels: 4 },
    })
        .png()
        .toBuffer();
}

async function squarePng(mark, size, background, fill = 0.94, hardEdge = false) {
    const resized = await sharp(mark)
        .resize(Math.round(size * fill), Math.round(size * fill), {
            fit: 'contain',
            background: transparent,
            kernel: sharp.kernel.lanczos3,
        })
        .png()
        .toBuffer();

    const glyph = hardEdge ? await hardenAlpha(resized, size <= 32 ? 110 : 88) : resized;

    return sharp({
        create: {
            width: size,
            height: size,
            channels: 4,
            background,
        },
    })
        .composite([{ input: glyph, gravity: 'centre' }])
        .png()
        .toBuffer();
}

function filenameFor(size) {
    if (size === 180) return 'apple-touch-icon.png';
    if (size === 192) return 'android-chrome-192x192.png';
    if (size === 512) return 'android-chrome-512x512.png';
    return `favicon-${size}x${size}.png`;
}

const mark = await extractMark(src);
await fs.writeFile(path.join(outDir, 'images/bynnas-mark.png'), mark);

const tabSizes = [16, 32, 48, 96];
const buffers = {};
for (const size of tabSizes) {
    // Fill most of the canvas; hard edges so no frosted plate in the browser tab
    buffers[size] = await squarePng(mark, size, transparent, size <= 32 ? 0.96 : 0.92, true);
    await fs.writeFile(path.join(outDir, filenameFor(size)), buffers[size]);
}
await fs.writeFile(path.join(outDir, 'favicon-48x48.png'), buffers[48]);
await fs.writeFile(path.join(outDir, 'favicon.ico'), await pngToIco([buffers[16], buffers[32], buffers[48]]));

for (const size of [180, 192, 512]) {
    const buf = await squarePng(mark, size, solidDark, 0.76);
    await fs.writeFile(path.join(outDir, filenameFor(size)), buf);
}

await fs.writeFile(
    path.join(outDir, 'site.webmanifest'),
    `${JSON.stringify(
        {
            name: 'Bynnas',
            short_name: 'Bynnas',
            icons: [
                { src: '/android-chrome-192x192.png', sizes: '192x192', type: 'image/png' },
                { src: '/android-chrome-512x512.png', sizes: '512x512', type: 'image/png' },
            ],
            theme_color: '#020617',
            background_color: '#020617',
            display: 'standalone',
        },
        null,
        2,
    )}\n`,
);

// Quick sanity: transparent share + preview on light tab color
const preview = await sharp(buffers[32])
    .resize(128, 128, { kernel: 'nearest' })
    .flatten({ background: { r: 243, g: 236, b: 224 } })
    .png()
    .toFile(path.join(outDir, 'favicon-preview-tab.png'));

for (const file of ['favicon.ico', 'favicon-32x32.png', 'favicon-48x48.png', 'images/bynnas-mark.png']) {
    const stat = await fs.stat(path.join(outDir, file));
    console.log(`${file}: ${(stat.size / 1024).toFixed(1)}KB`);
}
console.log('preview:', preview);
