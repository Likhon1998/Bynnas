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

/** Turn near-black logo canvas into real alpha so tab icons aren't a black square. */
async function knockoutBlack(inputPath) {
    const { data, info } = await sharp(inputPath)
        .ensureAlpha()
        .raw()
        .toBuffer({ resolveWithObject: true });

    for (let i = 0; i < data.length; i += 4) {
        const r = data[i];
        const g = data[i + 1];
        const b = data[i + 2];
        const luma = 0.2126 * r + 0.7152 * g + 0.0722 * b;

        if (luma < 18) {
            data[i + 3] = 0;
        } else if (luma < 36) {
            // Soft fringe so the cutout isn't jagged at small sizes
            data[i + 3] = Math.round(((luma - 18) / 18) * data[i + 3]);
        }
    }

    return sharp(data, {
        raw: {
            width: info.width,
            height: info.height,
            channels: 4,
        },
    })
        .png()
        .toBuffer();
}

async function squarePng(cutout, size, background, pad = 0.88) {
    const resized = await sharp(cutout)
        .resize(Math.round(size * pad), Math.round(size * pad), {
            fit: 'contain',
            background: transparent,
        })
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
        .png()
        .toBuffer();
}

function filenameFor(size) {
    if (size === 180) return 'apple-touch-icon.png';
    if (size === 192) return 'android-chrome-192x192.png';
    if (size === 512) return 'android-chrome-512x512.png';
    return `favicon-${size}x${size}.png`;
}

const cutout = await knockoutBlack(src);
await fs.writeFile(path.join(outDir, 'images/bynnas-mark.png'), cutout);

// Tab / browser icons: transparent canvas
const tabSizes = [16, 32, 48, 96];
const buffers = {};
for (const size of tabSizes) {
    buffers[size] = await squarePng(cutout, size, transparent, 0.92);
    await fs.writeFile(path.join(outDir, filenameFor(size)), buffers[size]);
}
await fs.writeFile(path.join(outDir, 'favicon-48x48.png'), buffers[48]);
await fs.writeFile(path.join(outDir, 'favicon.ico'), await pngToIco([buffers[16], buffers[32], buffers[48]]));

// Home-screen / PWA icons: solid dark plate (platforms expect opaque)
for (const size of [180, 192, 512]) {
    const buf = await squarePng(cutout, size, solidDark, 0.78);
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

for (const file of ['favicon.ico', 'favicon-48x48.png', 'apple-touch-icon.png', 'images/bynnas-mark.png']) {
    const stat = await fs.stat(path.join(outDir, file));
    console.log(`${file}: ${(stat.size / 1024).toFixed(1)}KB`);
}
