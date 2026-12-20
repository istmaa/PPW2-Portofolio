# DESIGN.md - HQ. Personal Developer Portfolio

## Identity & Direction

- **Owner**: Haydar Istma Ulhaq (`HQ.` / Haydar / Haqi)
- **Location**: Yogyakarta, Indonesia
- **Education**: Applied Bachelor's Degree in Software Engineering Technology (D4 TRPL), Universitas Gadjah Mada
- **Direction**: Modern studio-editorial developer portfolio. High-contrast matte charcoal hero and footer paired with warm off-white reading surfaces and a restrained moss/lime pigment accent. Wide desktop canvas (~90% viewport utilization) with clean typographic hierarchy.
- **Dial**: `ENERGY 3 / RHYTHM 3 / MOTION 2`
  - **ENERGY 3**: Confident full-bleed charcoal hero, bold display scale, crisp HQ. monogram identity.
  - **RHYTHM 3**: Varied section composition across scroll (full-bleed split hero + 4-column metadata bar -> asymmetric flagship project showcase -> editorial 2-column capabilities & stack -> full-bleed dark connect band).
  - **MOTION 2**: Subtle `IntersectionObserver` scroll-reveal (`14px` settle), tactile card hover lift, smooth mobile menu drawer, and form loading states, strictly respecting `prefers-reduced-motion: reduce`.

## Color Palette (WCAG AA Verified)

- **Dark Charcoal Surface**: `#141513` (`--ink-bg`), elevated `#1D1F1C` (`--ink-elevated`), hairline `#2D302B` (`--ink-border`), control border `#63685E` (3.20:1 UI)
- **Dark Surface Text**: `#F5F3EE` (16.52:1), secondary `#B8BCB2` (9.49:1)
- **Light Warm Off-White Canvas**: `#F5F3EE` (`--canvas`), crisp paper `#FFFFFF` (`--paper`), stone tint `#EAE6DC` (`--stone`), hairline `#DDD7CB` (`--line`), control border `#73756E` (4.67:1)
- **Light Surface Text**: `#141513` (16.52:1), secondary `#52544E` (6.92:1), placeholder `#64675F` (5.76:1)
- **Restrained Accent**:
  - On dark surfaces: Signal Lime `#C6F135` (13.99:1 with `#141513`) used strictly for the `HQ.` monogram dot, primary dark-surface CTA, and focal highlights.
  - On light surfaces: Deep Moss `#2B4C1F` (8.78:1 on off-white, 9.74:1 with white text), hover `#1F3916`, soft tint `#EBF3E4`.
- **Semantic Status** (always paired with text labels):
  - Published / Ready / Read: `#1F5127` on `#EAF5EB`
  - Draft / In Planning / Pending / Empty: `#854D0E` on `#FEF7E6`
  - Danger / Failed / Error: `#B42318` on `#FEF2F2`

## Typography

- **Display & Headings**: `Bricolage Grotesque` (700/800) with system sans fallback. Chosen for distinctive geometric warmth without relying on AI-default sans fonts.
- **Body & Interface**: `DM Sans` (400/500/600/700) for clean readability across long descriptions, forms, and admin tables.
- **Metadata & Technical Labels**: `IBM Plex Mono` (400/500/600) for index numbers, dates, cache keys, artisan commands, and technical tags.

## Key Decisions (R-31)

1. **`HQ.` monogram brand**: Replaces long legal name in the top bar with a memorable personal mark and frees horizontal navigation space.
2. **Wide 90% desktop container (`min(1320px, 90vw)`)**: Eliminates wasted side margins on 1366px and 1440px monitors while keeping reading paragraphs capped at `64ch`.
3. **Dark hero + light reading canvas**: Delivers immediate portfolio presence above the fold while keeping project catalogs, forms, and admin tables effortlessly readable.
4. **Actual vs. Sample project separation**: Prioritizes real CV projects (and honestly flags `In Planning` on TP Laboratory Android App) while preserving all 25 unique sample projects for UAS pagination/search/API demonstrations.
5. **Vanilla JS progressive enhancement**: Keeps animations and interactions lightweight (~85 lines), zero frontend framework dependencies, and easy to explain during UAS.
