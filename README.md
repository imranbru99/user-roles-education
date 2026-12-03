# Ivoryroom

User Roles Education is the operating desk Ivoryroom uses in Madrid for education work: customers, stock, money, and the people on the campus.

![Dashboard of Ivoryroom](docs/screenshots/dashboard.svg)

User Roles Education is the education desk Ivoryroom runs in Madrid, Spain. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ivoryroom
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `IVOR-0385`
- Three roles: owner, lead, and floor
- Sample rows that name Ivoryroom and are not the rows of another app
- Chat on the public site
- Spain profile: EUR, IVA 21%, timezone Europe/Madrid, locale es_ES, address 485 Calle Alcala
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ivoryroom uses User Roles Education to keep the day's work in Madrid: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `IVOR-0385`

This copy is seeded for Spain (EUR, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ivoryroom only.

## Books

### User Roles Education

Table `b0385_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- User Roles Education record 1 · Elena Silva Ivoryroom · Ivoryroom · 2555.00
- User Roles Education record 2 · Jonas Horvat Ivoryroom · Ivoryroom · 2579.00
- User Roles Education record 3 · Ines Silva Ivoryroom · Ivoryroom · 2603.00
- User Roles Education record 4 · Hugo Horvat Ivoryroom · Ivoryroom · 2627.00

### Accounts · User Roles Education

Table `b0385_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- User Roles Education party 1 · Greta Silva Ivoryroom · Ivoryroom · 2566.00
- User Roles Education party 2 · Luca Horvat Ivoryroom · Ivoryroom · 2590.00
- User Roles Education party 3 · Freya Silva Ivoryroom · Ivoryroom · 2614.00
- User Roles Education party 4 · Mateo Horvat Ivoryroom · Ivoryroom · 2638.00

### Money · Ivoryroom

Table `b0385_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- User Roles Education cash 1 · Clara Silva Ivoryroom · Ivoryroom · 2577.00
- User Roles Education cash 2 · Soren Horvat Ivoryroom · Ivoryroom · 2601.00
- User Roles Education cash 3 · Petra Silva Ivoryroom · Ivoryroom · 2625.00
- User Roles Education cash 4 · Nolan Horvat Ivoryroom · Ivoryroom · 2649.00

### Crew · Madrid

Table `b0385_crew`.

- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- User Roles Education crew 1 · Elena Silva Ivoryroom · Ivoryroom · 2588.00
- User Roles Education crew 2 · Jonas Horvat Ivoryroom · Ivoryroom · 2612.00
- User Roles Education crew 3 · Ines Silva Ivoryroom · Ivoryroom · 2636.00
- User Roles Education crew 4 · Hugo Horvat Ivoryroom · Ivoryroom · 2660.00

### Suppliers · User Roles Education

Table `b0385_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)

Sample rows already loaded:

- User Roles Education supply 1 · Greta Silva Ivoryroom · Ivoryroom · 2599.00
- User Roles Education supply 2 · Luca Horvat Ivoryroom · Ivoryroom · 2623.00
- User Roles Education supply 3 · Freya Silva Ivoryroom · Ivoryroom · 2647.00
- User Roles Education supply 4 · Mateo Horvat Ivoryroom · Ivoryroom · 2671.00

### Diary · Ivoryroom

Table `b0385_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- User Roles Education diary 1 · Clara Silva Ivoryroom · Ivoryroom · 2610.00
- User Roles Education diary 2 · Soren Horvat Ivoryroom · Ivoryroom · 2634.00
- User Roles Education diary 3 · Petra Silva Ivoryroom · Ivoryroom · 2658.00
- User Roles Education diary 4 · Nolan Horvat Ivoryroom · Ivoryroom · 2682.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ivoryroom Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Ivoryroom | manager@user-roles-education.test | password | Money, crew, and suppliers |
| Jonas Horvat Ivoryroom | staff@user-roles-education.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **User Roles Education**. The first sample already there is “User Roles Education record 1 · Elena Silva Ivoryroom · Ivoryroom”.
3. The lead checks **Money · Ivoryroom** and marks what was paid.
4. Crew changes go on **Crew · Madrid**. Supplier changes go on **Suppliers · User Roles Education**.
5. The day closes with a line on **Diary · Ivoryroom**.
6. Settings is where the owner changes the logo, the Spain tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ivoryroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ivoryroom uses it for the desk assistant: draft a reply, summarize **Diary · Ivoryroom**, or turn a education note into a customer message in the language of Spain.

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

Ivoryroom uses it when a EUR document has to print in the script Madrid actually uses. An invoice prefix `IVOR-0385`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for User Roles Education stay readable in the local script. A post, a knowledge article, or a record title from **User Roles Education** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ivoryroom in Madrid
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Spain and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

