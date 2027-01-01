# Foxitiguard Knowledge Base — Data Schema (v1)

## categories.json
```json
{
  "version": "string",
  "updated": "YYYY-MM-DD",
  "categories": [
    {
      "id": "string (unique, lowercase)",
      "slug": "string (url-friendly)",
      "name_en": "string",
      "name_bn": "string",
      "desc_en": "string",
      "desc_bn": "string",
      "icon": "string (matches existing icon set)",
      "article_count": "integer"
    }
  ]
}
```

## Article file: data/articles/{id}.json
```json
{
  "id": "hosting-001",
  "category_id": "hosting",
  "slug": "how-to-order-web-hosting",
  "status": "published",
  "created": "2026-12-07",
  "updated": "2026-12-07",
  "title_en": "string",
  "title_bn": "string",
  "summary_en": "string (1-2 sentences)",
  "summary_bn": "string",
  "keywords_en": ["keyword1", "keyword2"],
  "keywords_bn": ["কীওয়ার্ড১", "কীওয়ার্ড২"],
  "content_en": "Markdown-style plain text with ## headings",
  "content_bn": "বাংলা বিষয়বস্তু",
  "related": ["hosting-002", "account-001"],
  "troubleshooting": {
    "en": ["Step or tip 1", "Step or tip 2"],
    "bn": ["ধাপ ১", "ধাপ ২"]
  }
}
```

## Naming convention
- Article ID: `{category_id}-{###}` (e.g. pbx-001, pbx-002)
- File name: same as ID + `.json`
- Never reuse an ID. When expanding, continue the number sequence.

## Bilingual rules
- Both languages always present in the same file.
- Search indexes both keyword arrays + titles + summaries.
- UI language is chosen by user or auto-detected from query script.
