# Foxitiguard Knowledge Base — Architecture (Phase 1)

## 1. Folder structure

```
kb/
├── index.php                 # KB home, category list, search box
├── article.php               # Single article view (?id=hosting-001)
├── chat.php                  # Lightweight chat / guided search UI
├── ticket.php                # Simple ticket form (file-based)
├── ARCHITECTURE.md           # This file
├── data/
│   ├── categories.json       # All service categories
│   ├── schema.md             # Data schema reference
│   └── articles/             # One JSON file per article
│       ├── hosting-001.json
│       ├── hosting-002.json
│       └── ...
├── includes/
│   ├── config.php            # Paths, loaders, helpers
│   └── search.php            # Bilingual keyword + similarity search
├── assets/
│   ├── css/kb.css            # (to be styled to match main site)
│   └── js/kb.js              # Search UX, chat UI, lang toggle
└── tickets/                  # Submitted tickets as JSON files (protected)
```

## 2. Service categories (verified)

| ID          | English                     | Bengali                      |
|-------------|-----------------------------|------------------------------|
| hosting     | Web Hosting & Domain        | ওয়েব হোস্টিং ও ডোমেইন       |
| pbx         | Cloud PBX & VoIP            | ক্লাউড PBX ও VoIP            |
| did         | Business IP Number & DID    | বিজনেস IP নাম্বার ও DID      |
| callcenter  | Call Center Solutions       | কল সেন্টার সলিউশন            |
| security    | Cybersecurity               | সাইবারসিকিউরিটি              |
| sms         | Bulk SMS                    | বাল্ক এসএমএস                 |
| account     | Account, Billing & Portal   | অ্যাকাউন্ট, বিলিং ও পোর্টাল  |

No invented categories. Based on existing Foxitiguard website services.

## 3. Article count (Phase 1)

- 7 categories × 2 articles = **14 published bilingual articles**
- IDs: `{category}-{001}`, `{category}-{002}`
- Expansion later: continue sequence (003, 004…) without changing existing IDs

## 4. Bilingual content architecture

- Every article JSON holds both languages in the same file:
  - `title_en` / `title_bn`
  - `summary_en` / `summary_bn`
  - `keywords_en[]` / `keywords_bn[]`
  - `content_en` / `content_bn`
  - `troubleshooting.en[]` / `troubleshooting.bn[]`
- UI language: user toggle or auto from query script (Bengali Unicode range → bn)
- Search indexes both languages; cross-language soft matching included

## 5. Search & matching architecture

- File: `includes/search.php`
- Steps: normalize → tokenize → language detect → score each article
- Scoring weights: exact keyword > partial keyword > title > summary
- Other-language keywords/titles get lower but non-zero weight
- No external search engine, no MySQL FULLTEXT, no AI
- Ready for later expansion (more fields, synonym maps, better ranking)

## 6. PHP Chat system architecture

**Goal:** Guided help, not a full AI chatbot.

```
User message
    → language detect
    → kb_search(query)
    → if strong match: show top 1–3 article cards + “Open article”
    → if weak / none: show “Related categories” + “Create support ticket”
    → optional: quick replies (buttons) for common intents
```

- Frontend: `chat.php` + `assets/js/kb.js` (fetch to a small `api/search.php` or same page)
- No conversation memory server-side in v1 (stateless)
- No AI / LLM calls
- Can later add canned responses for greetings and billing/password intents

## 7. Support ticket architecture (file-based)

- Form on `ticket.php` or from chat “Create ticket”
- Fields: name, email, subject, message, optional article_id, optional category
- On submit: write `tickets/TKT-YYYYMMDD-XXXX.json` (random suffix)
- Protect `tickets/` via `.htaccess` (Deny from all) or place outside web root later
- Email notify: optional `mail()` to support@foxitiguard.com
- No admin panel in this phase — staff read files or email

## 8. Security & file protection

- All user input escaped with `kb_e()` / `htmlspecialchars`
- Article IDs sanitized to `[a-z0-9\-]`
- `tickets/` directory not web-readable
- No eval, no dynamic include of user paths
- CSRF token on ticket form
- Rate-limit ticket submits via session timestamp (same pattern as main site contact form)

## 9. Integration with main website

- KB lives under `/kb/` on the same domain (or subdomain)
- Reuse existing header/footer styles or link back to main site
- Do not replace existing pages; add as support resource
- Portal and main site already link to support — can add “Knowledge Base” link later

## 10. What is intentionally NOT included

- MySQL / any database
- Admin panel / CMS
- AI / LLM integration
- IVR integration
- Full website redesign
- 50 articles per category (only 2 for now)
