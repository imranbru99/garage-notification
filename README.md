# Vividloft

Garage Notification at Vividloft is how a Santiago garage opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Vividloft](docs/screenshots/dashboard.svg)

Garage Notification is the automotive desk Vividloft runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividloft
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0748`
- Three roles: owner, lead, and floor
- Sample rows that name Vividloft and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 848 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividloft uses Garage Notification to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0748`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividloft only.

## Books

### Garage Notification

Table `b0748_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Garage Notification record 1 · Mateo Fernandes Vividloft · Vividloft · 4652.00
- Garage Notification record 2 · Sofia Ibarra Vividloft · Vividloft · 4676.00
- Garage Notification record 3 · Camila Fernandes Vividloft · Vividloft · 4700.00
- Garage Notification record 4 · Andre Ibarra Vividloft · Vividloft · 4724.00

### Accounts · Garage Notification

Table `b0748_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **Approved** (`approved_flag`, bool)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Garage Notification party 1 · Lucia Fernandes Vividloft · Vividloft · 4663.00
- Garage Notification party 2 · Diego Ibarra Vividloft · Vividloft · 4687.00
- Garage Notification party 3 · Valentina Fernandes Vividloft · Vividloft · 4711.00
- Garage Notification party 4 · Noah Ibarra Vividloft · Vividloft · 4735.00

### Money · Vividloft

Table `b0748_cash`.

- **Payer** (`payer_name`, string)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Garage Notification cash 1 · Isabella Fernandes Vividloft · Vividloft · 4674.00
- Garage Notification cash 2 · Leo Ibarra Vividloft · Vividloft · 4698.00
- Garage Notification cash 3 · Maya Fernandes Vividloft · Vividloft · 4722.00
- Garage Notification cash 4 · Owen Ibarra Vividloft · Vividloft · 4746.00

### Crew · Santiago

Table `b0748_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Garage Notification crew 1 · Mateo Fernandes Vividloft · Vividloft · 4685.00
- Garage Notification crew 2 · Sofia Ibarra Vividloft · Vividloft · 4709.00
- Garage Notification crew 3 · Camila Fernandes Vividloft · Vividloft · 4733.00
- Garage Notification crew 4 · Andre Ibarra Vividloft · Vividloft · 4757.00

### Suppliers · Garage Notification

Table `b0748_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Garage Notification supply 1 · Lucia Fernandes Vividloft · Vividloft · 4696.00
- Garage Notification supply 2 · Diego Ibarra Vividloft · Vividloft · 4720.00
- Garage Notification supply 3 · Valentina Fernandes Vividloft · Vividloft · 4744.00
- Garage Notification supply 4 · Noah Ibarra Vividloft · Vividloft · 4768.00

### Diary · Vividloft

Table `b0748_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage Notification diary 1 · Isabella Fernandes Vividloft · Vividloft · 4707.00
- Garage Notification diary 2 · Leo Ibarra Vividloft · Vividloft · 4731.00
- Garage Notification diary 3 · Maya Fernandes Vividloft · Vividloft · 4755.00
- Garage Notification diary 4 · Owen Ibarra Vividloft · Vividloft · 4779.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividloft Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Vividloft | manager@garage-notification.test | password | Money, crew, and suppliers |
| Sofia Ibarra Vividloft | staff@garage-notification.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage Notification**. The first sample already there is “Garage Notification record 1 · Mateo Fernandes Vividloft · Vividloft”.
3. The lead checks **Money · Vividloft** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Garage Notification**.
5. The day closes with a line on **Diary · Vividloft**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividloft uses it for the desk assistant: draft a reply, summarize **Diary · Vividloft**, or turn a automotive note into a customer message in the language of Chile.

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

Vividloft uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `VIVI-0748`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage Notification stay readable in the local script. A post, a knowledge article, or a record title from **Garage Notification** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividloft in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

