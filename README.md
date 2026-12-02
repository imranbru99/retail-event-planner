# Vividlane

Vividlane in Mumbai: For retail in Mumbai, Vividlane uses Retail Event Planner instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Vividlane](docs/screenshots/dashboard.svg)

Retail Event Planner is the retail desk Vividlane runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividlane
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0048`
- Three roles: owner, lead, and floor
- Sample rows that name Vividlane and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 148 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividlane uses Retail Event Planner to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0048`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividlane only.

## Books

### Retail Event Planner

Table `b0048_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Taxable** (`taxable_item`, bool)
- **Owner** (`owner_name`, string)
- **Opened** (`opened_on`, date)

Sample rows already loaded:

- Retail Event Planner record 1 · Amina Ahmed · Vividlane · 952.00
- Retail Event Planner record 2 · Yusuf Chowdhury · Vividlane · 976.00
- Retail Event Planner record 3 · Noor Ahmed · Vividlane · 1000.00
- Retail Event Planner record 4 · Farid Chowdhury · Vividlane · 1024.00

### Accounts · Retail Event Planner

Table `b0048_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Window end** (`window_end`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Retail Event Planner party 1 · Hana Ahmed · Vividlane · 963.00
- Retail Event Planner party 2 · Imran Chowdhury · Vividlane · 987.00
- Retail Event Planner party 3 · Sadia Ahmed · Vividlane · 1011.00
- Retail Event Planner party 4 · Rahim Chowdhury · Vividlane · 1035.00

### Money · Vividlane

Table `b0048_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Event Planner cash 1 · Lamia Ahmed · Vividlane · 974.00
- Retail Event Planner cash 2 · Kabir Chowdhury · Vividlane · 998.00
- Retail Event Planner cash 3 · Nusrat Ahmed · Vividlane · 1022.00
- Retail Event Planner cash 4 · Tariq Chowdhury · Vividlane · 1046.00

### Crew · Mumbai

Table `b0048_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Retail Event Planner crew 1 · Amina Ahmed Vividlane · Vividlane · 985.00
- Retail Event Planner crew 2 · Yusuf Chowdhury Vividlane · Vividlane · 1009.00
- Retail Event Planner crew 3 · Noor Ahmed Vividlane · Vividlane · 1033.00
- Retail Event Planner crew 4 · Farid Chowdhury Vividlane · Vividlane · 1057.00

### Suppliers · Retail Event Planner

Table `b0048_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Event Planner supply 1 · Hana Ahmed Vividlane · Vividlane · 996.00
- Retail Event Planner supply 2 · Imran Chowdhury Vividlane · Vividlane · 1020.00
- Retail Event Planner supply 3 · Sadia Ahmed Vividlane · Vividlane · 1044.00
- Retail Event Planner supply 4 · Rahim Chowdhury Vividlane · Vividlane · 1068.00

### Diary · Vividlane

Table `b0048_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Retail Event Planner diary 1 · Lamia Ahmed Vividlane · Vividlane · 1007.00
- Retail Event Planner diary 2 · Kabir Chowdhury Vividlane · Vividlane · 1031.00
- Retail Event Planner diary 3 · Nusrat Ahmed Vividlane · Vividlane · 1055.00
- Retail Event Planner diary 4 · Tariq Chowdhury Vividlane · Vividlane · 1079.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividlane Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ahmed Vividlane | manager@retail-event-planner.test | password | Money, crew, and suppliers |
| Yusuf Chowdhury Vividlane | staff@retail-event-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Event Planner**. The first sample already there is “Retail Event Planner record 1 · Amina Ahmed · Vividlane”.
3. The lead checks **Money · Vividlane** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · Retail Event Planner**.
5. The day closes with a line on **Diary · Vividlane**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividlane uses it for the desk assistant: draft a reply, summarize **Diary · Vividlane**, or turn a retail note into a customer message in the language of India.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Vividlane uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `VIVI-0048`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Event Planner stay readable in the local script. A post, a knowledge article, or a record title from **Retail Event Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividlane in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

