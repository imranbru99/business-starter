# Hearthwest

Hearthwest in Lisbon: For local business in Lisbon, Hearthwest uses Business Starter instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Hearthwest](docs/screenshots/dashboard.svg)

Business Starter is the local business desk Hearthwest runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Hearthwest
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HEAR-0984`
- Three roles: owner, lead, and floor
- Sample rows that name Hearthwest and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 1084 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Hearthwest uses Business Starter to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HEAR-0984`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Hearthwest only.

## Books

### Business Starter

Table `b0984_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Opened** (`opened_on`, date)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Business Starter record 1 · Elena Moreau Hearthwest · Hearthwest · 4336.00
- Business Starter record 2 · Jonas Costa Hearthwest · Hearthwest · 4360.00
- Business Starter record 3 · Ines Moreau Hearthwest · Hearthwest · 4384.00
- Business Starter record 4 · Hugo Costa Hearthwest · Hearthwest · 4408.00

### Accounts · Business Starter

Table `b0984_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Handler** (`handler_name`, string)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Business Starter party 1 · Greta Moreau Hearthwest · Hearthwest · 4347.00
- Business Starter party 2 · Luca Costa Hearthwest · Hearthwest · 4371.00
- Business Starter party 3 · Freya Moreau Hearthwest · Hearthwest · 4395.00
- Business Starter party 4 · Mateo Costa Hearthwest · Hearthwest · 4419.00

### Money · Hearthwest

Table `b0984_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Business Starter cash 1 · Clara Moreau Hearthwest · Hearthwest · 4358.00
- Business Starter cash 2 · Soren Costa Hearthwest · Hearthwest · 4382.00
- Business Starter cash 3 · Petra Moreau Hearthwest · Hearthwest · 4406.00
- Business Starter cash 4 · Nolan Costa Hearthwest · Hearthwest · 4430.00

### Crew · Lisbon

Table `b0984_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Business Starter crew 1 · Elena Moreau Hearthwest · Hearthwest · 4369.00
- Business Starter crew 2 · Jonas Costa Hearthwest · Hearthwest · 4393.00
- Business Starter crew 3 · Ines Moreau Hearthwest · Hearthwest · 4417.00
- Business Starter crew 4 · Hugo Costa Hearthwest · Hearthwest · 4441.00

### Suppliers · Business Starter

Table `b0984_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Business Starter supply 1 · Greta Moreau Hearthwest · Hearthwest · 4380.00
- Business Starter supply 2 · Luca Costa Hearthwest · Hearthwest · 4404.00
- Business Starter supply 3 · Freya Moreau Hearthwest · Hearthwest · 4428.00
- Business Starter supply 4 · Mateo Costa Hearthwest · Hearthwest · 4452.00

### Diary · Hearthwest

Table `b0984_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Business Starter diary 1 · Clara Moreau Hearthwest · Hearthwest · 4391.00
- Business Starter diary 2 · Soren Costa Hearthwest · Hearthwest · 4415.00
- Business Starter diary 3 · Petra Moreau Hearthwest · Hearthwest · 4439.00
- Business Starter diary 4 · Nolan Costa Hearthwest · Hearthwest · 4463.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Hearthwest Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Hearthwest | manager@business-starter.test | password | Money, crew, and suppliers |
| Jonas Costa Hearthwest | staff@business-starter.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Starter**. The first sample already there is “Business Starter record 1 · Elena Moreau Hearthwest · Hearthwest”.
3. The lead checks **Money · Hearthwest** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · Business Starter**.
5. The day closes with a line on **Diary · Hearthwest**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Hearthwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Hearthwest uses it for the desk assistant: draft a reply, summarize **Diary · Hearthwest**, or turn a local business note into a customer message in the language of Portugal.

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

Hearthwest uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `HEAR-0984`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Starter stay readable in the local script. A post, a knowledge article, or a record title from **Business Starter** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Hearthwest in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

