#!/usr/bin/env python3
"""Turn posts/*.md (front matter + Markdown) into JSON files for sync-posts.php.

Usage: build-posts.py <posts_dir> <out_dir>
"""
import json
import pathlib
import re
import sys

import markdown

FRONT = re.compile(r"\A---\s*\n(.*?)\n---\s*\n(.*)\Z", re.S)
ALLOWED_STATUS = {"publish", "draft", "pending", "private"}


def parse(path):
    text = path.read_text(encoding="utf-8")
    m = FRONT.match(text)
    if not m:
        raise SystemExit(f"{path.name}: missing front matter (--- block at the top)")
    meta = {}
    for line in m.group(1).splitlines():
        if not line.strip() or line.lstrip().startswith("#"):
            continue
        key, sep, value = line.partition(":")
        if not sep:
            raise SystemExit(f"{path.name}: bad front matter line: {line!r}")
        meta[key.strip().lower()] = value.strip().strip('"').strip("'")
    body = m.group(2)

    if not meta.get("title"):
        raise SystemExit(f"{path.name}: front matter needs a title")
    slug = meta.get("slug") or path.stem
    if not re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*", slug):
        raise SystemExit(f"{path.name}: slug must be lowercase words joined by dashes")
    status = meta.get("status", "draft").lower()
    if status not in ALLOWED_STATUS:
        raise SystemExit(f"{path.name}: status must be one of {sorted(ALLOWED_STATUS)}")

    html = markdown.markdown(body, extensions=["extra", "sane_lists"], output_format="html")
    return {
        "source": path.name,
        "title": meta["title"],
        "slug": slug,
        "status": status,
        "excerpt": meta.get("excerpt", ""),
        "date": meta.get("date", ""),
        "categories": [c.strip() for c in meta.get("categories", "").split(",") if c.strip()],
        "content": html,
    }


def main():
    src, out = pathlib.Path(sys.argv[1]), pathlib.Path(sys.argv[2])
    out.mkdir(parents=True, exist_ok=True)
    slugs = {}
    for md in sorted(src.glob("*.md")):
        post = parse(md)
        if post["slug"] in slugs:
            raise SystemExit(f"{md.name}: slug '{post['slug']}' already used by {slugs[post['slug']]}")
        slugs[post["slug"]] = md.name
        (out / f"{post['slug']}.json").write_text(json.dumps(post, ensure_ascii=False), encoding="utf-8")
        print(f"built {md.name} -> {post['slug']} ({post['status']})")
    print(f"{len(slugs)} post(s)")


if __name__ == "__main__":
    main()
