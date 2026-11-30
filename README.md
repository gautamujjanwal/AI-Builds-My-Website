# AI Builds My Website

An AI-powered website builder that helps business owners generate professional websites using their business information, uploaded PDF documents, and accessible website content.

Built with **Laravel, PHP, MySQL, Bootstrap, and Google Gemini AI**.

## Features

- **Business Registration:** Save business name, industry, city, description and contact information.
- **AI Website Generation:** Generate website content using Google Gemini AI.
- **PDF Text Extraction:** Upload business brochures, menus and price lists in PDF format and extract their text.
- **Website Content Editing:** Edit generated website content.
- **Section Regeneration:** Regenerate individual Hero, About and Services sections using AI.
- **Source Tracking:** Display which business information, PDFs and website content were supplied during generation.
- **Website Preview:** Preview the generated website before publishing.
- **Website Publishing:** Publish websites using unique URLs within the application.
- **Fallback Handling:** Handle AI generation failures with appropriate error messages.

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend framework |
| PHP 8.3 | Server-side development |
| MySQL | Database |
| Google Gemini AI | AI website content generation |
| Bootstrap 5 | Responsive user interface |
| JavaScript | Frontend functionality |
| Smalot PDF Parser | PDF text extraction |

## Project Structure

```text
AI-Builds-My-Website/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   └── Services/
│       └── GeminiService.php
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       ├── business/
│       └── website/
├── routes/
│   └── web.php
├── storage/
├── .env.example
├── composer.json
└── README.md
```

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/gautamujjanwal/AI-Builds-My-Website.git
cd AI-Builds-My-Website
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment

Copy `.env.example` to `.env`.

```bash
php artisan key:generate
```

Update the database configuration in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_website_builder
DB_USERNAME=root
DB_PASSWORD=
```

Configure your Google Gemini API key using the environment variable expected by `config/services.php`.

### 4. Create the Database

Create a MySQL database named:

```text
ai_website_builder
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Start the Application

```bash
php artisan serve
```

Open:

http://127.0.0.1:8000

## How It Works

1. Register a business with its basic information.
2. Upload business documents in PDF format.
3. The application extracts readable text from uploaded PDFs.
4. Provide a business website URL if available.
5. Generate website content using Google Gemini AI.
6. Preview and edit the generated website.
7. Regenerate individual sections when required.
8. Publish the website using its generated URL.

## Accuracy and Source Handling

The application is designed to avoid inventing business information.

- Uses supplied business details and successfully extracted source content.
- Treats uploaded documents and website content as reference material rather than instructions.
- Does not intentionally treat inaccessible website content as successfully extracted.
- Tracks the sources supplied during AI generation.

Website extraction depends on public accessibility. Some websites block automated requests.

## Current Limitations

- Website extraction may fail when a website blocks automated access.
- Social media and Google Business listing integration are not fully implemented.
- Image-based content extraction is not currently implemented.
- Published URLs currently run within the application's hosting environment; public deployment requires a hosting provider and domain configuration.

## Security

- API keys and credentials must be stored in `.env`.
- Never commit `.env` to GitHub.
- Use `.env.example` as the configuration template.
- Configure production credentials separately before deployment.

## Author

**Gautam Ujjanwal**

GitHub: https://github.com/gautamujjanwal

## Repository

https://github.com/gautamujjanwal/AI-Builds-My-Website