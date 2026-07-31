# Precision Sparkle Cleaning CMS Rebuild Spec

## 1. System Architecture

### Presentation Layer
- Public pages are server-rendered CodeIgniter 4 views.
- Layouts are mobile-first and use custom CSS only.
- Alpine.js is reserved for small UI interactions such as menu toggles, accordions, modal states, and media previews.
- Bootstrap 5 is limited to the administration interface.

### Application Layer
- Controllers are split between public-facing and administration namespaces.
- A dedicated CMS registry defines whitelisted fields, validation, section ordering, and permission requirements.
- Sanitization is applied to controlled rich-text fields before persistence and again before rendering.
- Administrative changes are written to an audit log.

### Security Layer
- Authentication and authorization are handled by CodeIgniter Shield.
- CSRF protection is enabled for all state-changing requests.
- Public forms and auth endpoints are rate-limited.
- Output is escaped by default and any rich text is filtered through an allowlist sanitizer.
- Uploads are validated with actual MIME detection, re-encoded, renamed randomly, and stored outside the public directory.
- The site uses secure HTTP-only SameSite cookies, a strict Content Security Policy, and security headers.

### Data Layer
- MySQL or MariaDB stores structured content, form submissions, media metadata, audit logs, and navigation records.
- Shield tables store identities, groups, permissions, tokens, and login attempts.

### Media Layer
- Original uploads are kept in writable storage, not in the public web root.
- Media is served through a controller endpoint or signed route instead of direct file access.

## 2. Database Schema

### Shield Tables
- `users`
- `auth_identities`
- `auth_groups_users`
- `auth_permissions_users`
- `auth_logins`
- `auth_token_logins`
- `auth_remember_tokens`

### CMS Tables
- `cms_site_settings`
  - `id`, `setting_key`, `setting_value`, `value_type`, `updated_by`, timestamps
- `cms_pages`
  - `id`, `title`, `slug`, `summary`, `body`, `hero_image_id`, `layout_variant`, `is_active`, `sort_order`, SEO fields, timestamps
- `cms_page_sections`
  - `id`, `page_id`, `section_key`, `heading`, `subheading`, `body`, `image_id`, `cta_label`, `cta_url`, `is_enabled`, `sort_order`, timestamps
- `cms_home_sections`
  - `id`, `section_key`, `heading`, `subheading`, `body`, `image_id`, `cta_label`, `cta_url`, `is_enabled`, `sort_order`, timestamps
- `cms_services`
  - `id`, `title`, `slug`, `summary`, `body`, `icon_slug`, `image_id`, `price_label`, `is_featured`, `is_active`, `sort_order`, SEO fields, timestamps
- `cms_service_areas`
  - `id`, `title`, `slug`, `summary`, `city`, `state`, `postcode`, `body`, `image_id`, `is_active`, `sort_order`, timestamps
- `cms_faqs`
  - `id`, `question`, `answer`, `category`, `is_featured`, `is_active`, `sort_order`, timestamps
- `cms_testimonials`
  - `id`, `customer_name`, `company_name`, `rating`, `quote`, `image_id`, `is_featured`, `is_active`, `sort_order`, timestamps
- `cms_navigation_items`
  - `id`, `menu_location`, `label`, `url`, `route_name`, `parent_id`, `sort_order`, `is_visible`, timestamps
- `cms_media_assets`
  - `id`, `original_name`, `stored_name`, `mime_type`, `file_size`, `width`, `height`, `storage_path`, `alt_text`, `caption`, `uploaded_by`, timestamps, optional soft delete
- `cms_quote_requests`
  - `id`, contact fields, service reference, property details, preferred date, message, `status`, `source_url`, `ip_address`, `user_agent`, timestamps
- `cms_contact_enquiries`
  - `id`, contact fields, subject, message, `status`, `source_url`, `ip_address`, `user_agent`, timestamps
- `cms_audit_logs`
  - `id`, `actor_id`, `actor_email`, `module`, `entity_type`, `entity_id`, `action`, `before_data`, `after_data`, `ip_address`, `user_agent`, `created_at`

## 3. Route Map

### Public Routes
- `GET /` homepage
- `GET /about`
- `GET /services`
- `GET /services/(:segment)`
- `GET /service-areas`
- `GET /service-areas/(:segment)`
- `GET /faqs`
- `GET /quote`
- `POST /quote`
- `GET /contact`
- `POST /contact`
- `GET /media/(:num)` media stream endpoint
- `GET /pages/(:segment)` dynamic pages

### Authentication Routes
- `GET /login`
- `POST /login`
- `POST /logout`
- `GET /forgot`
- `POST /forgot`
- `GET /reset-password`
- `POST /reset-password`

### Administration Routes
- `GET /admin`
- `GET /admin/dashboard`
- `GET /admin/homepage`
- `GET /admin/pages`
- `GET /admin/services`
- `GET /admin/service-areas`
- `GET /admin/faqs`
- `GET /admin/testimonials`
- `GET /admin/media`
- `GET /admin/navigation`
- `GET /admin/site-settings`
- `GET /admin/seo`
- `GET /admin/quote-requests`
- `GET /admin/contact-enquiries`
- `GET /admin/admin-accounts`
- `GET /admin/audit-logs`

## 4. CMS Module Specification

### Dashboard
- Displays quote volume, contact volume, pending moderation items, recent audit entries, and publishing status.

### Homepage
- Singleton module with ordered sections.
- Each section can be enabled, disabled, reordered, and linked to media.

### Pages
- SEO-aware pages with structured sections.
- Sections use whitelisted rich text and linked media only.

### Services
- Public service listings with featured flags and SEO metadata.

### Service Areas
- Location-focused service coverage pages with structured summaries.

### FAQs
- Ordered question-answer items grouped by category.

### Testimonials
- Customer proof items with rating, quote, and optional image.

### Media Library
- Lists uploaded media, shows metadata, and supports safe re-upload/replacement.

### Navigation
- Menu builder with top-level and nested items, visibility, and ordering.

### Site Settings
- Singleton configuration for contact details, business hours, social links, and homepage defaults.

### SEO Metadata
- Centralized default SEO values and per-record overrides.

### Quote Requests
- Read-only inbox with status updates and assignment notes.

### Contact Enquiries
- Read-only inbox with status updates and assignment notes.

### Administrator Accounts
- Shield-backed user management for approved admin groups only.

### Audit Logs
- Read-only trail of CMS changes and security-relevant actions.

## 5. Roles and Permissions Matrix

### Groups
- `superadmin`
- `admin`
- `content_manager`
- `support`
- `developer`
- `user`

### Permissions
- `admin.access`
- `admin.dashboard`
- `admin.homepage.manage`
- `admin.pages.manage`
- `admin.services.manage`
- `admin.serviceareas.manage`
- `admin.faqs.manage`
- `admin.testimonials.manage`
- `admin.media.manage`
- `admin.navigation.manage`
- `admin.settings.manage`
- `admin.seo.manage`
- `admin.quotes.manage`
- `admin.contact.manage`
- `admin.admins.manage`
- `admin.audit.read`

### Matrix
- `superadmin`: all permissions
- `admin`: all content and admin permissions except full system ownership
- `content_manager`: homepage, pages, services, service areas, faqs, testimonials, media, navigation, SEO, audit read
- `support`: quote requests, contact enquiries, audit read, media read
- `developer`: settings, SEO, audit read, admin access, admin account support
- `user`: no admin permissions

## 6. Media-Upload Threat Model

### Threats
- PHP or script file disguised as an image
- SVG payloads with embedded script
- HTML or JavaScript uploads disguised by filename
- Archive or executable upload bypassing extension checks
- Polyglot files with ambiguous MIME
- Image bombs with huge dimensions or decompression cost
- Path traversal via supplied filenames
- Direct public execution of uploaded files
- Unescaped alt text or captions

### Mitigations
- Detect MIME from file contents, not client metadata.
- Accept only JPEG, PNG, and WebP.
- Reject SVG, HTML, JS, archives, PHP, and executables.
- Re-encode every accepted image through the image library.
- Assign random filenames and store paths outside the public web root.
- Keep a database record of original name, stored name, dimensions, and MIME type.
- Serve images through a controller route with explicit content type.
- Cap dimensions and file size in validation.
- Escape captions and alt text on output.
- Restrict media management to authenticated admins with the proper permission.

## 7. Implementation Phases

### Phase 0
- Scaffold the CodeIgniter 4 project.
- Install and configure Shield.
- Add environment and security defaults.

### Phase 1
- Create the CMS schema, base models, helper services, and shared layouts.
- Build authentication-aware public and admin shells.
- Enforce CSRF, rate limiting, security headers, and CSP.

### Phase 2
- Implement the public homepage, pages, services, service areas, FAQ, quote, and contact flows.
- Add media streaming and rich-text sanitization.

### Phase 3
- Implement admin CRUD for homepage, pages, services, service areas, FAQs, testimonials, navigation, settings, SEO, and media.
- Add dashboard metrics and audit logging.

### Phase 4
- Implement administrator account management, inbox workflows, moderation controls, and permission hardening.

### Phase 5
- Seed approved content, verify accessibility and mobile behavior, run regression checks, and prepare deployment guidance.
