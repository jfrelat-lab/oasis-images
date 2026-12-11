# OASIS images

The hub of [OASIS](https://github.com/jfrelat-lab/oasis): one manifest per image under `oasis/images/<world>/`, with its picture in `oasis/thumbs/`, the small files images add in `oasis/files/`, and the published list in `oasis/index.json`. A manifest is a recipe: its layers name where each part is fetched from, with the integrity it must have. The programs are not stored here.

```bash
node ../oasis/tools/oasis.mjs list
node ../oasis/tools/oasis.mjs run dos/c-dogs
```

Titles that cannot be published (commercial games) stay on their owner's computer as `oasis/images/<world>/local-*.json`, which git ignores. `node ../oasis/tools/oasis.mjs index --public` writes the index without them. Commit only that one.

The manifests are under the MIT licence. Each program they name keeps its own licence, given in its manifest (`license`, and `oasis/licenses/`).
