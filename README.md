# VisionSOP AI - Automated SOP Generator from Video

A production-ready SaaS application that converts screen-recorded videos into professional Standard Operating Procedure (SOP) documents using AI. Upload a video, and the system automatically extracts key frames, analyzes them with GPT-4o or Gemini 1.5 Pro, and generates step-by-step instructions with screenshots.

## Features

### Core
- **Video to SOP Conversion** - Upload MP4/WebM/MOV videos and get structured SOPs
- **AI-Powered Analysis** - Supports OpenAI GPT-4o and Google Gemini 1.5 Pro
- **Frame Extraction** - FFmpeg-based interval and scene-change detection
- **SOP Editor** - Drag & drop reordering, inline editing, add/delete steps
- **Export Options** - PDF (designed), Markdown, and HTML exports

### SaaS & Monetization
- **Subscription Plans** - Free, Pro, and Lifetime tiers
- **Payment Gateways** - Stripe and PayPal integration
- **Coupon System** - Percentage and fixed-amount discount codes
- **Usage Limits** - Per-plan video quotas with monthly reset

### Admin Panel
- **Dashboard** - Revenue, user, and project statistics
- **User Management** - CRUD, plan assignment, role management
- **Plans Management** - Create/edit subscription plans with Stripe/PayPal IDs
- **AI Settings** - Switch providers, customize prompts, configure models
- **Coupon Management** - Create and manage discount codes
- **System Logs** - Full activity audit trail
- **Earnings Dashboard** - Revenue tracking with date filtering

### UI/UX
- **Dark/Light Mode** - Toggle with localStorage persistence
- **Responsive Design** - TailwindCSS-based mobile-first layout
- **Processing Status** - Real-time polling with progress indicators
- **Multi-Language** - SOP output in 12+ languages

### Security
- CSRF protection on all forms
- XSS protection via Blade templating
- File validation and MIME type checking
- Rate limiting on uploads and API endpoints
- Secure API key storage via `.env`

## Tech Stack

| Component | Technology |
|-----------|-----------|
| Backend | PHP 8.2+, Laravel 10+ |
| Frontend | Blade, TailwindCSS, Alpine.js |
| Database | MySQL 8.0+ |
| AI | OpenAI GPT-4o, Google Gemini 1.5 Pro |
| Video | FFmpeg |
| Queue | Laravel Queues (Database/Redis) |
| Payments | Stripe, PayPal |
| PDF | DomPDF |
| Storage | Local + S3 (optional) |

## Installation

### Requirements
- PHP 8.2+
- Composer
- MySQL 8.0+
- FFmpeg installed on server
- Redis (optional, for queue/cache)

### Step 1: Clone & Install

```bash
git clone <repository-url> visionsop
cd visionsop
composer install
```

### Step 2: Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure:
- Database credentials (`DB_*`)
- AI API keys (`OPENAI_API_KEY` and/or `GEMINI_API_KEY`)
- Payment keys (`STRIPE_*`, `PAYPAL_*`)
- FFmpeg binary paths
- Queue connection

### Step 3: Database

```bash
php artisan migrate
php artisan db:seed
```

Default admin credentials:
- Email: `admin@visionsop.ai`
- Password: `password`

### Step 4: Storage Link

```bash
php artisan storage:link
```

### Step 5: Queue Worker

```bash
php artisan queue:work --queue=video-processing,default
```

### Step 6: Serve (Development)

```bash
php artisan serve
```

## Project Structure

```
app/
  Console/           - Artisan commands and scheduler
  Exceptions/        - Exception handler
  Http/
    Controllers/
      Admin/         - Admin panel controllers
      Auth/          - Authentication controllers
    Middleware/       - Admin, plan limits, guest checks
  Jobs/              - Queue jobs (video processing)
  Models/            - Eloquent models (User, Project, SopStep, Plan, etc.)
  Providers/         - Service providers (AI binding)
  Services/
    AI/              - OpenAI and Gemini service implementations
    ExportService    - PDF/Markdown/HTML export
    FFmpegService    - Video frame extraction
    PaymentService   - Stripe/PayPal integration
config/
  visionsop.php      - Main application configuration
  paypal.php         - PayPal configuration
database/
  factories/         - Model factories for testing
  migrations/        - Database schema
  seeders/           - Default data (admin user, plans)
resources/views/
  admin/             - Admin panel views
  auth/              - Login/Register
  exports/           - PDF/HTML export templates
  layouts/           - App and admin layouts
  payment/           - Payment flow views
  projects/          - Project CRUD views
  settings/          - User settings views
routes/
  web.php            - All web routes
  api.php            - API routes
tests/
  Feature/           - Feature tests (Auth, Projects)
```

## Configuration

### AI Provider

Set in `.env` or admin panel:

```
AI_PROVIDER=openai        # or 'gemini'
OPENAI_API_KEY=sk-...
OPENAI_MODEL=gpt-4o
GEMINI_API_KEY=AIza...
GEMINI_MODEL=gemini-1.5-pro
```

### FFmpeg

```
FFMPEG_BINARY=/usr/bin/ffmpeg
FFPROBE_BINARY=/usr/bin/ffprobe
FRAME_EXTRACTION_INTERVAL=3    # seconds between frames
```

### Stripe

1. Create products and prices in Stripe Dashboard
2. Add price IDs to plans in admin panel
3. Set webhook endpoint to `https://yourdomain.com/webhooks/stripe`
4. Configure webhook events: `checkout.session.completed`, `customer.subscription.deleted`, `invoice.payment_failed`

### PayPal

1. Create app in PayPal Developer Dashboard
2. Add client credentials to `.env`
3. Create subscription plans in PayPal and link IDs in admin

## Queue Processing

Video processing runs asynchronously. Start the worker:

```bash
# Database driver
php artisan queue:work --queue=video-processing,default --timeout=600

# Redis driver (recommended for production)
php artisan queue:work redis --queue=video-processing,default --timeout=600
```

For production, use Supervisor to keep workers running.

## Testing

```bash
php artisan test
```

## Deployment

1. Set `APP_ENV=production` and `APP_DEBUG=false`
2. Run `composer install --no-dev --optimize-autoloader`
3. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`
4. Set up Supervisor for queue workers
5. Configure web server (Nginx/Apache) to point to `public/`
6. Set up SSL certificate
7. Configure cron for scheduler: `* * * * * php /path/artisan schedule:run`

## License

Proprietary - All rights reserved.
