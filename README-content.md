# How to update this site

This site is plain HTML files in a folder. There is nothing to build or install.
You only need a text editor (Notepad, TextEdit, VS Code — anything) and a browser.

**The one rule:** repeatable things (a project, a course, a certificate, an
education entry) live between two comment lines:

```html
<!-- ITEM START: course -->
...the whole entry...
<!-- ITEM END -->
```

To add something, copy everything between (and including) those two lines,
paste it right below the last one, and change the values. Never delete the
comment lines — they are how you find the blocks again.

Save the file, then refresh the page in your browser to see the change.

---

## Add a course

1. Open `courses.html`.
2. Find the block `<!-- ITEM START: course -->` … `<!-- ITEM END -->` inside the
   list with `id="course-list"`. Copy one block, paste it below the last course.
3. Change these values:
   - `id="course-…" ` — must be unique, e.g. `id="course-advanced-css"`.
     Same word goes in the link `href="certificates.html#cert-…"` on the right.
   - `data-status` — one of: `completed`, `in-progress`, `planned`.
   - `data-topic` — one short word-group, e.g. `css`, `python`.
     If it is a brand-new topic, add a matching filter button in the
     "Filter courses by topic" row: copy a `<button>` line and set both
     `data-filter-value` and the visible text to the same new topic.
   - The title, the line after it (provider · dates), the one-line summary,
     the topic tags, and the list inside `<details>` (what you did).
   - The status tag on the right: for `completed` keep
     `class="tag tag--completed"`; otherwise use `class="tag"`.
4. If the course is finished or running, add its certificate too (below).
   If you are starting something new, also copy a block into the
   "Currently learning" list at the top of the page.

## Add a certificate

1. Open `certificates.html`.
2. Copy one `<!-- ITEM START: certificate -->` … `<!-- ITEM END -->` block and
   paste it below the last certificate.
3. Change these values:
   - `id="cert-…"` — unique, e.g. `cert-advanced-css`. The course page links
     to it with `certificates.html#cert-…`.
   - `data-issuer` and `data-year` — these drive the filter buttons. If the
     issuer or year is new, add a matching button in the filter rows (set
     `data-filter-value` and the button text to the same value).
   - Title, issuer, date line, credential ID, the lightbox caption
     (`data-lightbox-caption="…"`), the `alt="…" ` text, and the
     "Back to the course" link (`href="courses.html#course-…"`).
   - The two image paths: `href` and `src` on the line with
     `/assets/certificates/…` — both must be
     `/assets/certificates/<course-slug>.jpg` (same slug as `id="course-…"`).
   - Delete the `TODO` comment lines you have filled in; leave the others.
4. Put the image in first: save it as
   `assets/certificates/<course-slug>.jpg` (naming rules in
   `assets/README.md`). Until you have the real scan, copy any existing
   dummy `.jpg` and rename it — never point at a file that does not exist.
5. Link the course to it: in `courses.html`, set the certificate thumbnail's
   `href="certificates.html#cert-…"` on that course.

## Add an education entry

1. Open `education.html`.
2. Copy one `<!-- ITEM START: education -->` … `<!-- ITEM END -->` block and
   paste it below the last entry (newest first).
3. Change: the heading (program), `data-level` (one of `secondary`,
   `higher-secondary`, `short-course`, `self-study`, `degree`), and the rows
   in the `<div class="dl">` list (Institution, Duration, Status…).
4. Unknown facts stay as `<!-- TODO: … -->` comments — when you learn the
   years, result or subjects, uncomment that row and fill in the value.
5. The image caption under the photo should name the document, e.g.
   "Certificate or transcript — HSC".
6. The document image lives at `assets/education/<slug>.jpg`, e.g.
   `assets/education/degree-certificate.jpg` — put the file there first
   (copy a dummy `.jpg` as a stand-in), then point the block's `href` and
   `src` at that exact path.

## Add a project

1. Open `projects.html`, copy one `<!-- ITEM START: project -->` …
   `<!-- ITEM END -->` card block, paste it in the grid. Change the
   `href="projects/<slug>.html"`, `data-category` (must match a filter
   button: `web-development`, `study`, `personal` — or add a button),
   `data-year`, the tag text, title, one-line summary and year.
2. Copy the file `_project-template.html` to `projects/<slug>.html`
   (lowercase name with hyphens, same as the card's href).
3. In the new file, replace every `TODO-…` slot: title, summary, description,
   slug, category, year, role, tools, overview, what you did, result,
   screenshots, and the previous/next links (delete the link that has no
   target). Every path starts with `/` (site root) — leave that alone, and
   set the four image paths to
   `/assets/projects/<slug>/cover.jpg`, `shot-1.jpg`, `shot-2.jpg`.
4. Put the images in first: create `assets/projects/<slug>/` and save
   `cover.jpg` (1600×900), `shot-1.jpg`, `shot-2.jpg`, `shot-3.jpg`
   (1600×1000 each). Copy a dummy `.jpg` as a stand-in until the real
   screenshots exist. Naming rules: `assets/README.md`.
5. Real projects: delete `data-sample` from the card, and delete the
   `<meta name="robots" content="noindex">` line plus its
   `REMOVE WHEN REAL` comment in the new file.
6. Point the previous and next projects on the neighbouring pages at the new
   slug.

## Swap a dummy image for a real one

Every image slot has a fixed file name (the full list is the table in
`assets/README.md`). You never edit HTML to swap an image:

1. Prepare the real file: a photo or scan, longest side **1600 px or less**,
   under **300 KB**, saved as `.jpg` (lowercase name, hyphens, no spaces).
2. Overwrite the dummy with the same name — same folder, same file name.
   Example: the real WordPress certificate replaces
   `assets/certificates/wordpress-development.jpg`.
3. In the HTML, find that item and delete `data-sample` from its opening tag
   (see "Remove the Sample tag" below) so the Sample badge disappears.
4. Update the **Status** column for that file in `assets/README.md`
   (`dummy` → `real`).
5. Check the `alt="…"` text still describes the new image, and refresh the
   page — nothing else changes.

Covers and screenshots work identically: overwrite
`assets/projects/<slug>/cover.jpg` or `shot-1.jpg`, delete `data-sample`
from the project card, update the status table.

## Remove the Sample tag

Real entries must not look like samples. In the entry's opening tag, delete
`data-sample` (just that word). The Sample badge disappears by itself —
it is drawn only when that attribute exists.

---

## Checklist before publishing

Search each term in every file (in VS Code: Ctrl+Shift+F / Cmd+Shift+F;
in a simple editor: open files one by one and use Ctrl+F / Cmd+F):

| Search for | What it means | What to do |
|---|---|---|
| `data-sample` | Placeholder content still labelled as sample | Delete the attribute on anything that is now real |
| `TODO` | A fact or value nobody has confirmed yet | Fill it in, or delete the commented-out block if it will never apply |
| `NEW_FOCUS` | The undecided new direction (shown literally on purpose) | Replace every occurrence with the real direction |
| `REMOVE WHEN REAL` | Sample pages are hidden from search engines on purpose | Delete the `noindex` line and the comment once the page is real |
| `hello@sadman.dev` | Email address not yet confirmed | Confirm it, or replace it everywhere |

Leave the `DEMO LINK` and `ORIGINAL SITE` blocks commented out until you
actually have a demo file or a live URL for them.
