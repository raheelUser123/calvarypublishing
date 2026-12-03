#!/usr/bin/env python3
"""Generate 1200x630 branded header images for blog posts.

Usage: python3 tools/generate-blog-images.py
Reads title/category from data/blog/*.php and writes assets/img/blog/{slug}.jpg
(existing images are skipped unless --force is passed).
"""
import glob, os, re, sys, textwrap, random
from PIL import Image, ImageDraw, ImageFont

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
FONT_DIR = '/usr/share/fonts/truetype/liberation'
SERIF = os.path.join(FONT_DIR, 'LiberationSerif-Bold.ttf')
SANS = os.path.join(FONT_DIR, 'LiberationSans-Bold.ttf')
NAVY, NAVY2, RED, WHITE = (7, 28, 54), (18, 49, 92), (227, 11, 31), (255, 255, 255)
TOP, BOTTOM, INK = (253, 236, 239), (232, 226, 245), (26, 26, 26)
CATS = {'christian-publishing': 'CHRISTIAN PUBLISHING', 'self-publishing': 'SELF-PUBLISHING',
        'writing': 'WRITING', 'design': 'DESIGN', 'marketing': 'MARKETING'}
W, H = 1200, 630
force = '--force' in sys.argv

for path in sorted(glob.glob(os.path.join(ROOT, 'data/blog/*.php'))):
    slug = os.path.basename(path)[:-4]
    out = os.path.join(ROOT, 'assets/img/blog', slug + '.jpg')
    if os.path.exists(out) and not force:
        continue
    src = open(path, encoding='utf-8').read()
    title = re.search(r"'title'\s*=>\s*'((?:[^'\\]|\\.)*)'", src).group(1).replace("\\'", "'")
    cat = re.search(r"'category'\s*=>\s*'([^']+)'", src).group(1)

    img = Image.new('RGB', (W, H), TOP)
    d = ImageDraw.Draw(img)
    for y in range(H):  # vertical gradient
        t = y / H
        d.line([(0, y), (W, y)], fill=tuple(int(TOP[i] + (BOTTOM[i] - TOP[i]) * t) for i in range(3)))
    rnd = random.Random(slug)
    for _ in range(3):  # soft decorative rings
        r = rnd.randint(140, 260); x = rnd.randint(780, 1150); y = rnd.randint(-60, 680)
        d.ellipse([x - r, y - r, x + r, y + r], outline=(240, 200, 210), width=2)
    # stylised book stack on the right
    d.ellipse([820, 470, 1140, 520], fill=(225, 205, 215))  # soft shadow
    for i, (col, off) in enumerate([(NAVY, 0), (RED, 26), (WHITE, 52)]):
        x0, y0 = 880 + off, 170 + i * 8
        d.rounded_rectangle([x0, y0, x0 + 180, y0 + 270], radius=8, fill=col, outline=(220, 200, 205))
        d.rectangle([x0 + 14, y0, x0 + 20, y0 + 270], fill=RED if col != RED else NAVY)
    # cross mark
    d.rectangle([1015, 250, 1029, 330], fill=NAVY); d.rectangle([992, 274, 1052, 288], fill=NAVY)

    f_cat = ImageFont.truetype(SANS, 22)
    label = CATS.get(cat, cat.upper())
    tw = d.textlength(label, font=f_cat)
    d.rounded_rectangle([70, 70, 70 + tw + 36, 112], radius=21, fill=RED)
    d.text((88, 78), label, font=f_cat, fill=WHITE)

    size = 60
    while True:
        f_t = ImageFont.truetype(SERIF, size)
        lines = textwrap.wrap(title, width=max(10, int(730 / (size * 0.48))))
        if len(lines) * size * 1.18 <= 340 and all(d.textlength(l, font=f_t) <= 760 for l in lines) or size <= 34:
            break
        size -= 2
    y = 150
    for l in lines:
        d.text((70, y), l, font=f_t, fill=NAVY); y += int(size * 1.18)
    d.rectangle([70, y + 18, 150, y + 24], fill=RED)
    d.text((70, H - 80), 'CALVARY PUBLISHERS', font=ImageFont.truetype(SANS, 24), fill=NAVY)
    d.text((70, H - 48), 'Faith. Hope. Inspiration.', font=ImageFont.truetype(SERIF, 20), fill=RED)
    img.save(out, 'JPEG', quality=86, optimize=True, progressive=True)
    print('wrote', os.path.relpath(out, ROOT))
