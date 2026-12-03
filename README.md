# Lumenhouse

In Paris, Lumenhouse runs Work Order Tracker as the daily book of the plant, from the first quote to the paid invoice.

![Dashboard of Lumenhouse](docs/screenshots/dashboard.svg)

Work Order Tracker is the manufacturing desk Lumenhouse runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lumenhouse
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LUME-0154`
- Three roles: owner, lead, and floor
- Sample rows that name Lumenhouse and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 254 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lumenhouse uses Work Order Tracker to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LUME-0154`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lumenhouse only.

## Books

### Work Order Tracker

Table `b0154_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Unit cost** (`unit_cost`, decimal)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Work Order Tracker record 1 · Elena Moreau Lumenhouse · Lumenhouse · 2966.00
- Work Order Tracker record 2 · Jonas Costa Lumenhouse · Lumenhouse · 2990.00
- Work Order Tracker record 3 · Ines Moreau Lumenhouse · Lumenhouse · 3014.00
- Work Order Tracker record 4 · Hugo Costa Lumenhouse · Lumenhouse · 3038.00

### Accounts · Work Order Tracker

Table `b0154_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Customer since** (`since_on`, date)
- **Handler** (`handler_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Work Order Tracker party 1 · Greta Moreau Lumenhouse · Lumenhouse · 2977.00
- Work Order Tracker party 2 · Luca Costa Lumenhouse · Lumenhouse · 3001.00
- Work Order Tracker party 3 · Freya Moreau Lumenhouse · Lumenhouse · 3025.00
- Work Order Tracker party 4 · Mateo Costa Lumenhouse · Lumenhouse · 3049.00

### Money · Lumenhouse

Table `b0154_cash`.

- **Money record** (`money_title`, string)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Work Order Tracker cash 1 · Clara Moreau Lumenhouse · Lumenhouse · 2988.00
- Work Order Tracker cash 2 · Soren Costa Lumenhouse · Lumenhouse · 3012.00
- Work Order Tracker cash 3 · Petra Moreau Lumenhouse · Lumenhouse · 3036.00
- Work Order Tracker cash 4 · Nolan Costa Lumenhouse · Lumenhouse · 3060.00

### Crew · Paris

Table `b0154_crew`.

- **Person** (`crew_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Work Order Tracker crew 1 · Elena Moreau Lumenhouse · Lumenhouse · 2999.00
- Work Order Tracker crew 2 · Jonas Costa Lumenhouse · Lumenhouse · 3023.00
- Work Order Tracker crew 3 · Ines Moreau Lumenhouse · Lumenhouse · 3047.00
- Work Order Tracker crew 4 · Hugo Costa Lumenhouse · Lumenhouse · 3071.00

### Suppliers · Work Order Tracker

Table `b0154_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Work Order Tracker supply 1 · Greta Moreau Lumenhouse · Lumenhouse · 3010.00
- Work Order Tracker supply 2 · Luca Costa Lumenhouse · Lumenhouse · 3034.00
- Work Order Tracker supply 3 · Freya Moreau Lumenhouse · Lumenhouse · 3058.00
- Work Order Tracker supply 4 · Mateo Costa Lumenhouse · Lumenhouse · 3082.00

### Diary · Lumenhouse

Table `b0154_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Work Order Tracker diary 1 · Clara Moreau Lumenhouse · Lumenhouse · 3021.00
- Work Order Tracker diary 2 · Soren Costa Lumenhouse · Lumenhouse · 3045.00
- Work Order Tracker diary 3 · Petra Moreau Lumenhouse · Lumenhouse · 3069.00
- Work Order Tracker diary 4 · Nolan Costa Lumenhouse · Lumenhouse · 3093.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lumenhouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Lumenhouse | manager@work-order-tracker.test | password | Money, crew, and suppliers |
| Jonas Costa Lumenhouse | staff@work-order-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Work Order Tracker**. The first sample already there is “Work Order Tracker record 1 · Elena Moreau Lumenhouse · Lumenhouse”.
3. The lead checks **Money · Lumenhouse** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Work Order Tracker**.
5. The day closes with a line on **Diary · Lumenhouse**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lumenhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lumenhouse uses it for the desk assistant: draft a reply, summarize **Diary · Lumenhouse**, or turn a manufacturing note into a customer message in the language of France.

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

Lumenhouse uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `LUME-0154`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Work Order Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Work Order Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lumenhouse in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

