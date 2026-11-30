import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import sharp from 'sharp';
import pngToIco from 'png-to-ico';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const src = path.join(root, 'public/images/bynnas-logo.png');
const outDir = path.join(root, 'public');
const bg = { r: 2, g: 6, b: 23, alpha: 1 };

async function squarePng(size) {
    const resized = await sharp(src)
        .resize(Math.round(size * 0.82), Math.round(size * 0.82), {
            fit: 'contain',
            background: { r: 0, g: 0, b: 0, alpha: 0 },
        })
        .toBuffer();

    return sharp({
        create: {
            width: size,
            height: size,
            channels: 4,
            background: bg,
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

const sizes = [16, 32, 48, 96, 180, 192, 512];
const buffers = {};

for (const size of sizes) {
    buffers[size] = await squarePng(size);
    await fs.writeFile(path.join(outDir, filenameFor(size)), buffers[size]);
}

await fs.writeFile(path.join(outDir, 'favicon-48x48.png'), buffers[48]);
await fs.writeFile(path.join(outDir, 'favicon.ico'), await pngToIco([buffers[16], buffers[32], buffers[48]]));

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

for (const file of ['favicon.ico', 'favicon-48x48.png', 'apple-touch-icon.png', 'site.webmanifest']) {
    const stat = await fs.stat(path.join(outDir, file));
    console.log(`${file}: ${(stat.size / 1024).toFixed(1)}KB`);
}
