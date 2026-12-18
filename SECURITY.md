# Security Policy

## Scope
The live site at <https://sheikh-sadman.vercel.app> and the source in this repository.

## Reporting a vulnerability
Report suspected vulnerabilities **privately**:

- Use the *Report a vulnerability* button on this repository's Security tab, or
- Use the contact page on the site: <https://sheikh-sadman.vercel.app/contact>

Include the affected URL, a description, and steps to reproduce. There is no bounty
program; reports are acknowledged on a best-effort basis.

## What protects the site
- **HTTPS everywhere** with HSTS (1 year, includeSubDomains).
- **Strict Content-Security-Policy** delivered from `vercel.json`: scripts only from
  this origin or by exact SHA-256 hash (no `unsafe-inline`), styles only from this
  origin or Google Fonts, images only from this origin, `frame-ancestors 'none'`,
  `base-uri 'self'`, `form-action 'self'`.
- **X-Frame-Options: DENY**, **X-Content-Type-Options: nosniff**,
  **Referrer-Policy: strict-origin-when-cross-origin**,
  **Cross-Origin-Opener-Policy: same-origin**, and a locked-down
  **Permissions-Policy** (no camera, microphone, geolocation, payment, sensors…).
- **No cookies, no accounts, no user data stored, no third-party JavaScript.**
  The contact form is offline until a real endpoint is configured and carries a
  honeypot field for when it goes live.
- **Static-only architecture**: no server-side code and no package dependencies in
  this repository, which keeps the supply chain at zero.
- **Deployment** on Vercel: TLS termination, DDoS absorption and edge filtering.

## When the form goes live
Adding a form endpoint (e.g. Web3Forms) requires extending `connect-src` /
`form-action` in `vercel.json` accordingly — update this file at the same time.
