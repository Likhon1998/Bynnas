"""Premium navbar logo: remove black plate, tight crop, crisp export."""
from PIL import Image
import os

src = r"d:\Projects\Bynnas\public\images\bynnas-logo-source.png"
img = Image.open(src).convert("RGBA")
w, h = img.size
pixels = img.load()
out = Image.new("RGBA", (w, h), (0, 0, 0, 0))
op = out.load()

for y in range(h):
    for x in range(w):
        r, g, b, a = pixels[x, y]
        mx = max(r, g, b)
        mn = min(r, g, b)
        lum = 0.2126 * r + 0.7152 * g + 0.0722 * b
        chroma = mx - mn

        if lum <= 20 and chroma < 14:
            continue
        if lum <= 30 and chroma < 9:
            continue
        op[x, y] = (r, g, b, a)

clean = out.copy()
cp = clean.load()
for y in range(1, h - 1):
    for x in range(1, w - 1):
        r, g, b, a = op[x, y]
        if a == 0:
            continue
        lum = 0.2126 * r + 0.7152 * g + 0.0722 * b
        chroma = max(r, g, b) - min(r, g, b)
        if lum > 38 or chroma >= 12:
            continue
        empty = sum(
            1
            for dy in (-1, 0, 1)
            for dx in (-1, 0, 1)
            if not (dx == 0 and dy == 0) and op[x + dx, y + dy][3] < 10
        )
        if empty >= 5:
            cp[x, y] = (0, 0, 0, 0)

out = clean
bbox = out.getbbox()
pad_x, pad_y = 10, 8
out = out.crop((
    max(0, bbox[0] - pad_x),
    max(0, bbox[1] - pad_y),
    min(w, bbox[2] + pad_x),
    min(h, bbox[3] + pad_y),
))

target_w = 720
scale = target_w / out.size[0]
out = out.resize(
    (target_w, max(1, int(out.size[1] * scale))),
    Image.Resampling.LANCZOS,
)

dest = r"d:\Projects\Bynnas\public\images\bynnas-logo.png"
full = r"d:\Projects\Bynnas\public\images\bynnas-logo-full.png"
out.save(dest, "PNG", optimize=True)
out.save(full, "PNG", optimize=True)
print("saved", out.size, "corner", out.getpixel((1, 1)), "bytes", os.path.getsize(dest))
