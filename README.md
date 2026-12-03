# Riverforge

Riverforge keeps Batch Tracker on one screen so a manufacturing team in Doha can see jobs, stock, and cash together.

![Dashboard of Riverforge](docs/screenshots/dashboard.svg)

Batch Tracker is the manufacturing desk Riverforge runs in Doha, Qatar. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in QAR. Tax is seeded as VAT at 0%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Riverforge
- Admin at `/admin` with a dashboard that counts every book in QAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0211`
- Three roles: owner, lead, and floor
- Sample rows that name Riverforge and are not the rows of another app
- Chat on the public site
- Qatar profile: QAR, VAT 0%, timezone Asia/Qatar, locale ar_QA, address 311 Corniche
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Riverforge uses Batch Tracker to keep the day's work in Doha: the main record, the people who pay, the money in QAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0211`

This copy is seeded for Qatar (QAR, VAT 0%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Riverforge only.

## Books

### Batch Tracker

Table `b0211_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Batch Tracker record 1 · Omar Haddad Riverforge · Riverforge · 4049.00
- Batch Tracker record 2 · Layla Qureshi Riverforge · Riverforge · 4073.00
- Batch Tracker record 3 · Hassan Haddad Riverforge · Riverforge · 4097.00
- Batch Tracker record 4 · Yara Qureshi Riverforge · Riverforge · 4121.00

### Accounts · Batch Tracker

Table `b0211_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Batch Tracker party 1 · Karim Haddad Riverforge · Riverforge · 4060.00
- Batch Tracker party 2 · Hiba Qureshi Riverforge · Riverforge · 4084.00
- Batch Tracker party 3 · Samir Haddad Riverforge · Riverforge · 4108.00
- Batch Tracker party 4 · Dina Qureshi Riverforge · Riverforge · 4132.00

### Money · Riverforge

Table `b0211_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Batch Tracker cash 1 · Rashid Haddad Riverforge · Riverforge · 4071.00
- Batch Tracker cash 2 · Salma Qureshi Riverforge · Riverforge · 4095.00
- Batch Tracker cash 3 · Farid Haddad Riverforge · Riverforge · 4119.00
- Batch Tracker cash 4 · Amira Qureshi Riverforge · Riverforge · 4143.00

### Crew · Doha

Table `b0211_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Batch Tracker crew 1 · Omar Haddad Riverforge · Riverforge · 4082.00
- Batch Tracker crew 2 · Layla Qureshi Riverforge · Riverforge · 4106.00
- Batch Tracker crew 3 · Hassan Haddad Riverforge · Riverforge · 4130.00
- Batch Tracker crew 4 · Yara Qureshi Riverforge · Riverforge · 4154.00

### Suppliers · Batch Tracker

Table `b0211_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Batch Tracker supply 1 · Karim Haddad Riverforge · Riverforge · 4093.00
- Batch Tracker supply 2 · Hiba Qureshi Riverforge · Riverforge · 4117.00
- Batch Tracker supply 3 · Samir Haddad Riverforge · Riverforge · 4141.00
- Batch Tracker supply 4 · Dina Qureshi Riverforge · Riverforge · 4165.00

### Diary · Riverforge

Table `b0211_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Batch Tracker diary 1 · Rashid Haddad Riverforge · Riverforge · 4104.00
- Batch Tracker diary 2 · Salma Qureshi Riverforge · Riverforge · 4128.00
- Batch Tracker diary 3 · Farid Haddad Riverforge · Riverforge · 4152.00
- Batch Tracker diary 4 · Amira Qureshi Riverforge · Riverforge · 4176.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Riverforge Owner | admin@example.com | password | Every book, settings, and users |
| Omar Haddad Riverforge | manager@batch-tracker.test | password | Money, crew, and suppliers |
| Layla Qureshi Riverforge | staff@batch-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Batch Tracker**. The first sample already there is “Batch Tracker record 1 · Omar Haddad Riverforge · Riverforge”.
3. The lead checks **Money · Riverforge** and marks what was paid.
4. Crew changes go on **Crew · Doha**. Supplier changes go on **Suppliers · Batch Tracker**.
5. The day closes with a line on **Diary · Riverforge**.
6. Settings is where the owner changes the logo, the Qatar tax, or the QAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Riverforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Riverforge uses it for the desk assistant: draft a reply, summarize **Diary · Riverforge**, or turn a manufacturing note into a customer message in the language of Qatar.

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

Riverforge uses it when a QAR document has to print in the script Doha actually uses. An invoice prefix `RIVE-0211`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Batch Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Batch Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Riverforge in Doha
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in QAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Qatar and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

