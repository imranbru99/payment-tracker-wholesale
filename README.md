# Lanternbarn

Payment Tracker Wholesale at Lanternbarn is how a Austin warehouse opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Lanternbarn](docs/screenshots/dashboard.svg)

Payment Tracker Wholesale is the wholesale desk Lanternbarn runs in Austin, United States. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in USD. Tax is seeded as Sales tax at 8.25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanternbarn
- Admin at `/admin` with a dashboard that counts every book in USD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0788`
- Three roles: owner, lead, and floor
- Sample rows that name Lanternbarn and are not the rows of another app
- Chat on the public site
- United States profile: USD, Sales tax 8.25%, timezone America/Chicago, locale en_US, address 888 Congress Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanternbarn uses Payment Tracker Wholesale to keep the day's work in Austin: the main record, the people who pay, the money in USD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Sales tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0788`

This copy is seeded for United States (USD, Sales tax 8.25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanternbarn only.

## Books

### Payment Tracker Wholesale

Table `b0788_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Payment Tracker Wholesale record 1 · Mateo Fernandes Lanternbarn · Lanternbarn · 612.00
- Payment Tracker Wholesale record 2 · Sofia Ibarra Lanternbarn · Lanternbarn · 636.00
- Payment Tracker Wholesale record 3 · Camila Fernandes Lanternbarn · Lanternbarn · 660.00
- Payment Tracker Wholesale record 4 · Andre Ibarra Lanternbarn · Lanternbarn · 684.00

### Accounts · Payment Tracker Wholesale

Table `b0788_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)
- **Balance** (`balance_due`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Payment Tracker Wholesale party 1 · Lucia Fernandes Lanternbarn · Lanternbarn · 623.00
- Payment Tracker Wholesale party 2 · Diego Ibarra Lanternbarn · Lanternbarn · 647.00
- Payment Tracker Wholesale party 3 · Valentina Fernandes Lanternbarn · Lanternbarn · 671.00
- Payment Tracker Wholesale party 4 · Noah Ibarra Lanternbarn · Lanternbarn · 695.00

### Money · Lanternbarn

Table `b0788_cash`.

- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Payment Tracker Wholesale cash 1 · Isabella Fernandes Lanternbarn · Lanternbarn · 634.00
- Payment Tracker Wholesale cash 2 · Leo Ibarra Lanternbarn · Lanternbarn · 658.00
- Payment Tracker Wholesale cash 3 · Maya Fernandes Lanternbarn · Lanternbarn · 682.00
- Payment Tracker Wholesale cash 4 · Owen Ibarra Lanternbarn · Lanternbarn · 706.00

### Crew · Austin

Table `b0788_crew`.

- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Payment Tracker Wholesale crew 1 · Mateo Fernandes Lanternbarn · Lanternbarn · 645.00
- Payment Tracker Wholesale crew 2 · Sofia Ibarra Lanternbarn · Lanternbarn · 669.00
- Payment Tracker Wholesale crew 3 · Camila Fernandes Lanternbarn · Lanternbarn · 693.00
- Payment Tracker Wholesale crew 4 · Andre Ibarra Lanternbarn · Lanternbarn · 717.00

### Suppliers · Payment Tracker Wholesale

Table `b0788_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Payment Tracker Wholesale supply 1 · Lucia Fernandes Lanternbarn · Lanternbarn · 656.00
- Payment Tracker Wholesale supply 2 · Diego Ibarra Lanternbarn · Lanternbarn · 680.00
- Payment Tracker Wholesale supply 3 · Valentina Fernandes Lanternbarn · Lanternbarn · 704.00
- Payment Tracker Wholesale supply 4 · Noah Ibarra Lanternbarn · Lanternbarn · 728.00

### Diary · Lanternbarn

Table `b0788_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)

Sample rows already loaded:

- Payment Tracker Wholesale diary 1 · Isabella Fernandes Lanternbarn · Lanternbarn · 667.00
- Payment Tracker Wholesale diary 2 · Leo Ibarra Lanternbarn · Lanternbarn · 691.00
- Payment Tracker Wholesale diary 3 · Maya Fernandes Lanternbarn · Lanternbarn · 715.00
- Payment Tracker Wholesale diary 4 · Owen Ibarra Lanternbarn · Lanternbarn · 739.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanternbarn Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Lanternbarn | manager@payment-tracker-wholesale.test | password | Money, crew, and suppliers |
| Sofia Ibarra Lanternbarn | staff@payment-tracker-wholesale.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Payment Tracker Wholesale**. The first sample already there is “Payment Tracker Wholesale record 1 · Mateo Fernandes Lanternbarn · Lanternbarn”.
3. The lead checks **Money · Lanternbarn** and marks what was paid.
4. Crew changes go on **Crew · Austin**. Supplier changes go on **Suppliers · Payment Tracker Wholesale**.
5. The day closes with a line on **Diary · Lanternbarn**.
6. Settings is where the owner changes the logo, the United States tax, or the USD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanternbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanternbarn uses it for the desk assistant: draft a reply, summarize **Diary · Lanternbarn**, or turn a wholesale note into a customer message in the language of United States.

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

Lanternbarn uses it when a USD document has to print in the script Austin actually uses. An invoice prefix `LANT-0788`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Payment Tracker Wholesale stay readable in the local script. A post, a knowledge article, or a record title from **Payment Tracker Wholesale** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanternbarn in Austin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in USD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United States and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

