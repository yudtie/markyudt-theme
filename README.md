# markyudt — WordPress Theme

Custom WordPress theme built from scratch for [markyudt.com](https://markyudt.com), designed to demonstrate that hand-built themes outperform page-builder-generated ones.

## Stack

- WordPress (custom theme, no page builders)
- PHP templates
- SCSS (vanilla, no preprocessor framework)
- Vanilla JavaScript (no jQuery)
- ACF Free for project custom fields

## Performance

Custom theme vs the previous Elementor build:

| Metric | Custom Theme | Elementor |
|---|---|---|
| Mobile Performance (PageSpeed) | 96 | 62 |
| Desktop Performance (PageSpeed) | 98 | 77 |
| GTmetrix Grade | A (95%) | C (74%) |
| Largest Contentful Paint | 707ms | 3.6s |
| Page Size | 2.81MB | 4.03MB |

Full case study: [markyudt.com/performance-case-study](https://markyudt.com/performance-case-study/)

## Architecture & Decisions

See [`MARKYUDT-PROJECT.md`](./MARKYUDT-PROJECT.md) for the complete project reference — file structure, design tokens, ACF schema, JS features, and accumulated learnings.

## Author

Mark Yudt — [markyudt.com](https://markyudt.com)