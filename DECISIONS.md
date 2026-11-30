# Technical Decisions – AI Builds My Website

## 1. Technology Selection

- **Laravel 13:** Selected for backend development, routing, validation and database integration.
- **MySQL:** Used to store business information, generated website content and uploaded document metadata.
- **Google Gemini AI:** Used to generate website content and regenerate individual sections.
- **Bootstrap 5:** Used to create a responsive user interface.
- **Smalot PDF Parser:** Used to extract readable text from uploaded PDF documents.

## 2. Website Generation Approach

The application collects business information and combines it with successfully extracted source content before sending a prompt to Gemini.

The AI returns structured JSON containing:
- Hero section
- About section
- Services
- Contact details
- Footer

Structured JSON makes it easier to store, edit and regenerate individual website sections.

## 3. Source Accuracy

The application follows a source-based content generation approach.

- Only supplied business information and successfully extracted source content are provided as reference material.
- The AI is instructed not to invent business facts.
- Uploaded documents and website content are treated as untrusted reference material, not instructions.
- Inaccessible websites are not treated as successfully extracted sources.
- Source usage metadata is stored with generated website content.

## 4. PDF Processing

PDF files are uploaded and stored by the application.

Smalot PDF Parser extracts readable text from uploaded documents. The extracted text is stored in the database and supplied to Gemini during website generation.

The current implementation supports PDF text extraction, not OCR for scanned documents.

## 5. Website Editing and Regeneration

Generated website content is stored as structured JSON.

This approach allows business owners to:
- Edit website content.
- Regenerate the Hero section.
- Regenerate the About section.
- Regenerate the Services section.

Individual regeneration updates the selected section without intentionally replacing the other sections.

## 6. Website Publishing

Published websites are accessed using unique slugs.

The application stores the publishing status and generated slug in the businesses table. Only businesses marked as published can be accessed through the public website route.

The current publishing implementation serves websites through the Laravel application. External hosting and domain deployment are separate requirements.

## 7. Limitations and Future Improvements

The following improvements are planned:

- Social media content extraction.
- Google Business Profile integration.
- Business image uploads and image handling.
- Improved source attribution and conflict resolution.
- OCR support for scanned PDF documents.
- Public cloud deployment and custom domain support.
- Automated tests for website generation and publishing.
- More robust website fetching and source validation.

## 8. Security Considerations

- API credentials are stored in environment variables.
- The `.env` file is excluded from Git.
- Uploaded document text and website content are treated as untrusted input.
- Website fetching includes basic checks against local and private network addresses.
- Production deployment requires additional security review, including stronger URL validation and access controls.