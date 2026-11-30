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

/** Pull the colorful mark off the dark plate — keep soft anti-aliased edges. */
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

        // Neutral dark plate → transparent (preserve saturated blue/purple)
        if (a < 6 || (luma < 42 && sat < 0.26) || (luma < 18 && sat < 0.4)) {
            data[i + 3] = 0;
        } else if (luma < 50 && sat < 0.32) {
            data[i + 3] = Math.min(a, Math.round(((sat - 0.16) / 0.16) * a));
        }
    }

    return sharp(data, {
        raw: { width: info.width, height: info.height, channels: 4 },
    })
        .trim({ threshold: 4 })
        // Upscale once so every favicon size downsamples from a clean master
        .resize(512, 512, {
            fit: 'contain',
            background: transparent,
            kernel: sharp.kernel.lanczos3,
        })
        .png()
        .toBuffer();
}

async function squarePng(mark, size, background, fill = 0.9) {
    const inner = Math.max(1, Math.round(size * fill));
    const resized = await sharp(mark)
        .resize(inner, inner, {
            fit: 'contain',
            background: transparent,
            kernel: sharp.kernel.lanczos3,
        })
        .png()
        .toBuffer();

    return sharp({
        create: {
            width: size,
            height: size,
            channels: 4,
            background,
        },
    })
        .composite([{ input: resized, gravity: 'centre' }])
        .png({ compressionLevel: 9, adaptiveFiltering: true })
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

// Smooth anti-aliased sizes for retina tabs (Chrome often picks 32 @2x ≈ 64)
const tabSizes = [16, 32, 48, 64, 96, 128, 192];
const buffers = {};
for (const size of tabSizes) {
    const fill = size <= 32 ? 0.92 : 0.9;
    buffers[size] = await squarePng(mark, size, transparent, fill);
    await fs.writeFile(path.join(outDir, filenameFor(size)), buffers[size]);
}

await fs.writeFile(path.join(outDir, 'favicon-48x48.png'), buffers[48]);
await fs.writeFile(
    path.join(outDir, 'favicon.ico'),
    await pngToIco([buffers[16], buffers[32], buffers[48]]),
);

// SVG wraps a 128px master so Chrome tabs stay sharp on HiDPI
const master128 = buffers[128].toString('base64');
const svg = `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128" width="128" height="128">
  <image href="data:image/png;base64,${master128}" width="128" height="128" preserveAspectRatio="xMidYMid meet"/>
</svg>
`;
await fs.writeFile(path.join(outDir, 'favicon.svg'), svg);

for (const size of [180, 192, 512]) {
    const buf = await squarePng(mark, size, solidDark, 0.78);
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

for (const file of ['favicon.svg', 'favicon.ico', 'favicon-32x32.png', 'favicon-64x64.png', 'favicon-128x128.png']) {
    const stat = await fs.stat(path.join(outDir, file));
    console.log(`${file}: ${(stat.size / 1024).toFixed(1)}KB`);
}
