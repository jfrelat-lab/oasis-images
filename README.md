# OASIS images

[![tests](https://github.com/jfrelat-lab/oasis/actions/workflows/test.yml/badge.svg)](https://github.com/jfrelat-lab/oasis/actions/workflows/test.yml) [![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE) [![Browse the images](https://img.shields.io/badge/%E2%96%B6%20browse-the%20images-00d0a0)](https://oasis-images.pages.dev)

### The hub of [OASIS](https://github.com/jfrelat-lab/oasis): one recipe per image, browsed and run at [oasis-images.pages.dev](https://oasis-images.pages.dev).

**Each image here is a manifest of a few kilobytes. It names the layers its program is built from, where they are fetched from and the integrity they must have, the machine it needs and how it starts. The programs themselves are not stored here.**

| | |
|---|---|
| `oasis/images/<world>/<name>.json` | the manifests: `dos/`, `linux/` (an Android game too), `win32/`, `pc/` |
| `oasis/thumbs/` | their pictures, taken by MIRAGE itself |
| `oasis/files/` | the small files an image adds: a config, a passwd, an XF86Config |
| `oasis/licenses/` | a programme's terms where its publisher gives no address for them |
| `oasis/index.json` | the published list, which the site reads |

## Run one

```bash
git clone --recursive https://github.com/jfrelat-lab/oasis
git clone https://github.com/jfrelat-lab/oasis-images
node oasis/tools/oasis.mjs run linux/doom-1994
```

Or in the page: [oasis-images.pages.dev](https://oasis-images.pages.dev).

## Add one

1. Write `oasis/images/<world>/<name>.json` (the format: [OASIS's docs/OASIS.md](https://github.com/jfrelat-lab/oasis/blob/main/docs/OASIS.md)). Each remote layer comes from where its authors published it, with its `integrity`.
2. Run it: `node ../oasis/tools/oasis.mjs run <world>/<name>`, in a terminal or a window.
3. Name its licence (`license`, `licenseName`), and add a `caution` where the terms are not a free licence.
4. Give it `tags`, `game` or `4K intro` first where it is one: the shelves, the filters and the search use them. Reuse the words other images have.
5. Add its picture in `oasis/thumbs/` (320 pixels wide, taken from the image running in MIRAGE).
6. `node ../oasis/tools/oasis.mjs index --public`, then open a pull request. OASIS's CI checks every manifest and the index.

Titles that cannot be published (commercial games) stay on their owner's computer as `oasis/images/<world>/local-*.json`, which git ignores. `index --public` leaves them out.

## License

The manifests are [MIT](LICENSE). Each program they name keeps its own licence, given in its manifest.
