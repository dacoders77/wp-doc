#!/usr/bin/env python3
"""Build the /docs/ section from docs/*.md.

Each file starts with front matter:
---
title: Page title
section: Getting started      # sidebar group
order: 10                     # sort order (lower first)
summary: One line under the title
---
The file name (without .md) is the URL: docs/restore-process.md -> /docs/restore-process/
docs/index.md is /docs/.

Usage: build-docs.py <docs_dir> <out_dir>
Writes <out_dir>/<slug>.html (page body), <out_dir>/<slug>.toc.json and <out_dir>/nav.json.
"""
import json
import pathlib
import re
import shutil
import sys

import markdown

FRONT = re.compile(r"\A---\s*\n(.*?)\n---\s*\n(.*)\Z", re.S)


def parse(path):
    text = path.read_text(encoding="utf-8")
    m = FRONT.match(text)
    if not m:
        raise SystemExit(f"{path.name}: missing front matter")
    meta = {}
    for line in m.group(1).splitlines():
        if line.strip() and not line.lstrip().startswith("#"):
            k, _, v = line.partition(":")
            meta[k.strip().lower()] = v.strip().strip('"').strip("'")
    if not meta.get("title"):
        raise SystemExit(f"{path.name}: needs a title")
    slug = path.stem
    if not re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*", slug):
        raise SystemExit(f"{path.name}: file name must be lowercase words joined by dashes")
    return meta, m.group(2), slug


def main():
    src, out = pathlib.Path(sys.argv[1]), pathlib.Path(sys.argv[2])
    out.mkdir(parents=True, exist_ok=True)
    pages = []
    for md_file in sorted(src.glob("*.md")):
        meta, body, slug = parse(md_file)
        md = markdown.Markdown(
            extensions=["extra", "sane_lists", "toc", "admonition"],
            extension_configs={"toc": {"permalink": "#", "permalink_class": "anchor", "toc_depth": "2-3"}},
            output_format="html",
        )
        html = md.convert(body)
        # Wrap tables so wide ones scroll on phones.
        # Images live in docs/img/; the theme swaps the placeholder for the real URL.
        html = html.replace('src="img/', 'src="{{DOCS_ASSETS}}/img/')
        html = html.replace("<table>", '<div class="table-wrap"><table>').replace("</table>", "</table></div>")
        (out / f"{slug}.html").write_text(html, encoding="utf-8")
        toc = [
            {"id": t["id"], "name": t["name"], "children": [{"id": c["id"], "name": c["name"]} for c in t.get("children", [])]}
            for t in md.toc_tokens
        ]
        (out / f"{slug}.toc.json").write_text(json.dumps(toc, ensure_ascii=False), encoding="utf-8")
        pages.append({
            "slug": slug,
            "title": meta["title"],
            "section": meta.get("section", "Docs"),
            "order": int(meta.get("order", 100)),
            "summary": meta.get("summary", ""),
        })
        print(f"built docs/{md_file.name} -> /docs/{'' if slug == 'index' else slug + '/'}")

    if (src / "img").is_dir():
        shutil.copytree(src / "img", out / "img", dirs_exist_ok=True)

    pages.sort(key=lambda p: (p["order"], p["title"]))
    sections = []
    for p in pages:
        if not sections or sections[-1]["name"] != p["section"]:
            # Keep the first appearance order of each section.
            existing = next((s for s in sections if s["name"] == p["section"]), None)
            if existing:
                existing["pages"].append(p)
                continue
            sections.append({"name": p["section"], "pages": []})
        sections[-1]["pages"].append(p)
    (out / "nav.json").write_text(json.dumps({"sections": sections, "order": [p["slug"] for p in pages]}, ensure_ascii=False), encoding="utf-8")
    print(f"{len(pages)} doc page(s)")


if __name__ == "__main__":
    main()
