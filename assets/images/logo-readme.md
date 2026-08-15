Logo files and export instructions

Files:
- `assets/images/logo.svg` — Active emblem + wordmark (editable SVG).
- `assets/images/logo-variant2.svg` — Elegant wordmark.
- `assets/images/logo-variant3.svg` — Monogram (BW) mark.

Recommended sizes to export (PNG):
- `favicon-32.png` — 32x32
- `favicon-16.png` — 16x16
- `logo-180.png` — 180x180 (iOS touch)
- `logo-512.png` — 512x512 (Android / web manifest)

Quick export with ImageMagick (if installed):

```bash
# generate PNGs from SVG
magick convert -density 300 assets/images/logo.svg -background none -resize 512x512 assets/images/logo-512.png
magick convert -density 300 assets/images/logo.svg -background none -resize 180x180 assets/images/logo-180.png
magick convert -density 300 assets/images/logo.svg -background none -resize 32x32 assets/images/favicon-32.png
magick convert -density 300 assets/images/logo.svg -background none -resize 16x16 assets/images/favicon-16.png
```

Or use Inkscape GUI: open SVG -> Export PNG Image -> set desired pixel size -> Export.

If you pick one variant, I can export PNGs for you and add favicon tags to `includes/header.php`.