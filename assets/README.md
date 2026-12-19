# Images: where they live and how to replace them

Every picture the site shows has **one fixed file name**. To put a real photo
or scan in place of a dummy, you overwrite the file with the same name — you
never edit HTML for a swap.

This site is published at `https://sheikh-sadman.vercel.app`.

## Naming rules

- **Lowercase only**, words joined with **hyphens** — no spaces, no capitals.
- **JPG only** for photos and scans (`.jpg`).
- **1600 px on the longest side at most**, **under 300 KB** per file.
- The **slug in the filename equals the page or course slug** — the same
  lowercase hyphen name already used in the address, e.g. the course
  `course-wordpress-development` / page `projects/bloom-wellness-studio.html`
  uses `wordpress-development.jpg` and `bloom-wellness-studio/`.

## Every expected file

| Path | What it shows | Recommended size | Status |
|---|---|---|---|
| `assets/brand/favicon.svg` | Icon in the browser tab | any size (SVG) | real |
| `assets/brand/icon-512.svg` | Square icon used when the site is shared | 512 × 512 | real |
| `assets/brand/logo-horizontal.svg` | Source file for the site logo (pages carry their own inline copy; this file is not linked) | any size (SVG) | real (source only) |
| `assets/brand/og.png` | Image shown when the site is shared (og:image on every page) | 1200 × 630 | real — built from the brand mark |
| `assets/brand/apple-touch-icon.png` | Icon iOS adds to the home screen | 512 × 512 | real — built from the brand mark |
| `assets/profile/portrait.jpg` | Photo of Sheikh Sadman (Home + About) | 720 × 720 (file); CSS crops 3:4 | real — replace with a higher-resolution portrait when available |
| `assets/tech/python.svg` | Python logo chip floating by the Home portrait | any size (SVG) | real — official brand-colour logo (Devicon, MIT) |
| `assets/tech/java.svg` | Java logo chip floating by the Home portrait | any size (SVG) | real — official brand-colour logo (Devicon, MIT) |
| `assets/tech/mysql.svg` | MySQL logo chip floating by the Home portrait | any size (SVG) | real — official brand-colour logo (Devicon, MIT) |
| `assets/flags/{en,bn,hi,ar,es,pt,fr,id,ru}.svg` | Language-switcher flags in the header | rendered 20×15 | flag-icons (MIT), ISO 4×3 artwork |
| `assets/certificates/wordpress-development.jpg` | WordPress Development certificate (Dhaka IT Institute) | 1600 × 1200 | dummy |
| `assets/certificates/full-stack-web-development.jpg` | Full-Stack Web Development certificate | 1600 × 1200 | dummy |
| `assets/certificates/introduction-to-data-analysis.jpg` | Introduction to Data Analysis certificate | 1600 × 1200 | dummy |
| `assets/certificates/academic-writing.jpg` | Academic Writing certificate | 1600 × 1200 | dummy |
| `assets/certificates/spreadsheet-fundamentals.jpg` | MOS Excel certificate | 1600 × 1200 | dummy |
| `assets/certificates/public-speaking.jpg` | IELTS certificate | 1600 × 1200 | dummy |
| `assets/certificates/wordpress-development.pdf` | Downloadable PDF behind "Download PDF" on the WordPress certificate | any PDF | missing — not supplied yet |
| `assets/education/ssc-certificate.jpg` | SSC certificate (shown on Education) | 1200 × 1600 | dummy |
| `assets/education/ssc-transcript.jpg` | SSC transcript (not shown on the site yet) | 1200 × 1600 | dummy |
| `assets/education/hsc-certificate.jpg` | HSC certificate (shown on Education) | 1200 × 1600 | dummy |
| `assets/education/hsc-transcript.jpg` | HSC transcript (not shown on the site yet) | 1200 × 1600 | dummy |
| `assets/projects/apex-consulting-agency/cover.jpg` | Cover image on Home, Projects and the project page | 1600 × 900 | dummy |
| `assets/projects/apex-consulting-agency/shot-1.jpg` | Screenshot 1 on the project page | 1600 × 1000 | dummy |
| `assets/projects/apex-consulting-agency/shot-2.jpg` | Screenshot 2 on the project page | 1600 × 1000 | dummy |
| `assets/projects/apex-consulting-agency/shot-3.jpg` | Screenshot 3 (not shown on the site yet) | 1600 × 1000 | dummy |
| `assets/projects/bloom-wellness-studio/cover.jpg` | Cover image on Home, Projects and the project page | 1600 × 900 | dummy |
| `assets/projects/bloom-wellness-studio/shot-1.jpg` | Screenshot 1 on the project page | 1600 × 1000 | dummy |
| `assets/projects/bloom-wellness-studio/shot-2.jpg` | Screenshot 2 on the project page | 1600 × 1000 | dummy |
| `assets/projects/bloom-wellness-studio/shot-3.jpg` | Screenshot 3 (not shown on the site yet) | 1600 × 1000 | dummy |
| `assets/projects/sample-research-write-up/cover.jpg` | Cover image on Home, Projects and the project page | 1600 × 900 | dummy |
| `assets/projects/sample-research-write-up/shot-1.jpg` | Screenshot 1 on the project page | 1600 × 1000 | dummy |
| `assets/projects/sample-research-write-up/shot-2.jpg` | Screenshot 2 on the project page | 1600 × 1000 | dummy |
| `assets/projects/sample-research-write-up/shot-3.jpg` | Screenshot 3 (not shown on the site yet) | 1600 × 1000 | dummy |
| `assets/projects/sample-side-project/cover.jpg` | Cover image on Home, Projects and the project page | 1600 × 900 | dummy |
| `assets/projects/sample-side-project/shot-1.jpg` | Screenshot 1 on the project page | 1600 × 1000 | dummy |
| `assets/projects/sample-side-project/shot-2.jpg` | Screenshot 2 on the project page | 1600 × 1000 | dummy |
| `assets/projects/sample-side-project/shot-3.jpg` | Screenshot 3 (not shown on the site yet) | 1600 × 1000 | dummy |
| `assets/projects/travelco-website/cover.jpg` | Cover image on Home, Projects and the project page | 1600 × 900 | dummy |
| `assets/projects/travelco-website/shot-1.jpg` | Screenshot 1 on the project page | 1600 × 1000 | dummy |
| `assets/projects/travelco-website/shot-2.jpg` | Screenshot 2 on the project page | 1600 × 1000 | dummy |
| `assets/projects/travelco-website/shot-3.jpg` | Screenshot 3 (not shown on the site yet) | 1600 × 1000 | dummy |
| `assets/projects/urban-boutique-store/cover.jpg` | Cover image on Home, Projects and the project page | 1600 × 900 | dummy |
| `assets/projects/urban-boutique-store/shot-1.jpg` | Screenshot 1 on the project page | 1600 × 1000 | dummy |
| `assets/projects/urban-boutique-store/shot-2.jpg` | Screenshot 2 on the project page | 1600 × 1000 | dummy |
| `assets/projects/urban-boutique-store/shot-3.jpg` | Screenshot 3 (not shown on the site yet) | 1600 × 1000 | dummy |
| `assets/placeholders/certificate-placeholder.svg` | Fallback art for a brand-new certificate before its JPG exists — the site itself never links here | n/a | fallback |
| `assets/placeholders/project-cover-placeholder.svg` | Fallback art for a brand-new project cover — the site itself never links here | n/a | fallback |

A **dummy** file is a stand-in drawn from the placeholders: it shows its own
file name so you can tell the slots apart. It is not a real document.

## Swap: replace a dummy with a real file

1. Prepare the real file: JPG, lowercase hyphen name, longest side 1600 px or
   less, under 300 KB.
2. **Overwrite the dummy with the same name** — same folder, same file name.
   Example: the real WordPress certificate replaces
   `assets/certificates/wordpress-development.jpg`.
3. Open the page's HTML file, find that item, and **delete `data-sample`**
   from its opening tag (project card, course, certificate `li`, education
   block) — the Sample badge disappears by itself.
4. **Update the Status column** in the table above: `dummy` → `real`.

No code edits are needed for step 2; steps 3–4 are one word each.

## Add a new certificate

1. **File to add:** `assets/certificates/<course-slug>.jpg` — the slug is the
   course id without `course-`, e.g. course `course-advanced-css` →
   `advanced-css.jpg`. Copy any existing dummy `.jpg` and rename it as a
   stand-in until the real scan exists.
2. **Block to copy:** in `certificates.html`, one
   `<!-- ITEM START: certificate -->` … `<!-- ITEM END -->` block; paste it
   below the last certificate. Also copy a `<!-- ITEM START: course -->` block
   in `courses.html` if the course is not listed yet (details in
   `README-content.md`).
3. **Matching filename:** change the two image paths in the copied block —
   `href` and `src` — to `/assets/certificates/<course-slug>.jpg`, and give
   the block a unique `id="cert-<course-slug>"`.

## Add a new project

1. **Files to add:** create `assets/projects/<slug>/` containing `cover.jpg`
   (1600 × 900) plus `shot-1.jpg`, `shot-2.jpg`, `shot-3.jpg`
   (1600 × 1000). The slug is the page name, e.g.
   `projects/bakery-landing.html` → `assets/projects/bakery-landing/`.
   Copy dummy `.jpg` files and rename them as stand-ins.
2. **Block to copy:** in `projects.html`, one
   `<!-- ITEM START: project -->` … `<!-- ITEM END -->` card block; then copy
   `_project-template.html` to `projects/<slug>.html` and fill its `TODO-…`
   slots (details in `README-content.md`).
3. **Matching filename:** the card's `href` becomes `/projects/<slug>.html`,
   and the four image paths become `/assets/projects/<slug>/cover.jpg`,
   `/assets/projects/<slug>/shot-1.jpg`, `shot-2.jpg`, `shot-3.jpg` (in the
   card, on the project page, and in its screenshot links).

## Housekeeping

- `assets/certificates/.gitkeep` and `assets/projects/.gitkeep` are empty
  files that keep the folders in Git — do not delete or upload over them.
- The two SVGs in `assets/placeholders/` are only a fallback for new items;
  the live site does not reference them.
- Brand marks in `assets/tech/` are the official brand-colour logos imported
  from Devicon (MIT): Python keeps its PSF blue/yellow artwork, Java its
  red/blue cup, MySQL its brand-teal dolphin. They sit on the light
  `--chip` plate (`#e8f4fd`) so every mark reads clearly against the card
  and over any area of the portrait behind it.
