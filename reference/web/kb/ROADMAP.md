# Foxitiguard Knowledge Base — Development Roadmap

## Completed in this phase (Phase 1)

- [x] Folder structure
- [x] 7 verified service categories (categories.json)
- [x] JSON article schema + bilingual rules
- [x] 14 bilingual articles (2 per category) with troubleshooting
- [x] Search architecture (EN + BN keyword + light cross-language)
- [x] Chat system architecture (guided, non-AI)
- [x] File-based ticket architecture + protection
- [x] Config loaders (no MySQL)

## Next phases (only when you request)

### Phase 2 — UI shell
- index.php (categories + search)
- article.php (bilingual view + lang toggle)
- Minimal kb.css matching Foxitiguard red/black theme
- kb.js (search, lang toggle)

### Phase 3 — Chat + Ticket UI
- chat.php interface
- ticket.php form + mail notify
- Wire search API endpoint

### Phase 4 — Content expansion (on request only)
- Raise from 2 → 5 articles per category
- Preserve all existing IDs and files
- Same pattern for 10 / 20 / 30 / 40 / 50+

### Phase 5 — Polish
- Related-article links working in UI
- Better mobile layout
- Optional synonym list for common misspellings
- Link from main site footer / support page

## Rules going forward

1. Do not regenerate existing articles.
2. Do not invent new categories without verification.
3. Expand content only when explicitly requested.
4. Keep stack: PHP + JSON + JS + CSS only.
