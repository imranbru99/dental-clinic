# Ridgehall

Amsterdam is where Ridgehall put Dental Clinic. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Ridgehall](docs/screenshots/dashboard.svg)

Dental Clinic is the local business desk Ridgehall runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ridgehall
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIDG-0894`
- Three roles: owner, lead, and floor
- Sample rows that name Ridgehall and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 994 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ridgehall uses Dental Clinic to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIDG-0894`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ridgehall only.

## Books

### Dental Clinic

Table `b0894_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Dental Clinic record 1 · Elena Moreau Ridgehall · Ridgehall · 2626.00
- Dental Clinic record 2 · Jonas Costa Ridgehall · Ridgehall · 2650.00
- Dental Clinic record 3 · Ines Moreau Ridgehall · Ridgehall · 2674.00
- Dental Clinic record 4 · Hugo Costa Ridgehall · Ridgehall · 2698.00

### Accounts · Dental Clinic

Table `b0894_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Customer since** (`since_on`, date)
- **Due** (`due_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Dental Clinic party 1 · Greta Moreau Ridgehall · Ridgehall · 2637.00
- Dental Clinic party 2 · Luca Costa Ridgehall · Ridgehall · 2661.00
- Dental Clinic party 3 · Freya Moreau Ridgehall · Ridgehall · 2685.00
- Dental Clinic party 4 · Mateo Costa Ridgehall · Ridgehall · 2709.00

### Money · Ridgehall

Table `b0894_cash`.

- **Currency** (`currency_code`, string)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Dental Clinic cash 1 · Clara Moreau Ridgehall · Ridgehall · 2648.00
- Dental Clinic cash 2 · Soren Costa Ridgehall · Ridgehall · 2672.00
- Dental Clinic cash 3 · Petra Moreau Ridgehall · Ridgehall · 2696.00
- Dental Clinic cash 4 · Nolan Costa Ridgehall · Ridgehall · 2720.00

### Crew · Amsterdam

Table `b0894_crew`.

- **Station** (`station_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Dental Clinic crew 1 · Elena Moreau Ridgehall · Ridgehall · 2659.00
- Dental Clinic crew 2 · Jonas Costa Ridgehall · Ridgehall · 2683.00
- Dental Clinic crew 3 · Ines Moreau Ridgehall · Ridgehall · 2707.00
- Dental Clinic crew 4 · Hugo Costa Ridgehall · Ridgehall · 2731.00

### Suppliers · Dental Clinic

Table `b0894_supply`.

- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Dental Clinic supply 1 · Greta Moreau Ridgehall · Ridgehall · 2670.00
- Dental Clinic supply 2 · Luca Costa Ridgehall · Ridgehall · 2694.00
- Dental Clinic supply 3 · Freya Moreau Ridgehall · Ridgehall · 2718.00
- Dental Clinic supply 4 · Mateo Costa Ridgehall · Ridgehall · 2742.00

### Diary · Ridgehall

Table `b0894_diary`.

- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Dental Clinic diary 1 · Clara Moreau Ridgehall · Ridgehall · 2681.00
- Dental Clinic diary 2 · Soren Costa Ridgehall · Ridgehall · 2705.00
- Dental Clinic diary 3 · Petra Moreau Ridgehall · Ridgehall · 2729.00
- Dental Clinic diary 4 · Nolan Costa Ridgehall · Ridgehall · 2753.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ridgehall Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Ridgehall | manager@dental-clinic.test | password | Money, crew, and suppliers |
| Jonas Costa Ridgehall | staff@dental-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Dental Clinic**. The first sample already there is “Dental Clinic record 1 · Elena Moreau Ridgehall · Ridgehall”.
3. The lead checks **Money · Ridgehall** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Dental Clinic**.
5. The day closes with a line on **Diary · Ridgehall**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ridgehall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ridgehall uses it for the desk assistant: draft a reply, summarize **Diary · Ridgehall**, or turn a local business note into a customer message in the language of Netherlands.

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

Ridgehall uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `RIDG-0894`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Dental Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Dental Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ridgehall in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

