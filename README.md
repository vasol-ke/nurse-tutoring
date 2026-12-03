# Everwell Nursing Tutor

Booking site for **everwellnursingtutor.com**: U.S. nursing students and nurses book paid one-on-one tutoring and exam prep, and pay online with Stripe Checkout.

Built with Laravel 13, MySQL and plain Blade/CSS (no Node build step, so it runs on ordinary PHP hosting).

## What's included

- **Landing page, catalog and service pages** for all 50 credentials in *U.S. Nursing Pathways, Exams & Credentials*, grouped into six categories (entrance exams, nurse aide and allied health, licensure and NCLEX, degree and bridge programs, advanced practice, specialty and life support).
- **Booking form**: subject, type of help, 1 to 10 hours, date and start time in the client's U.S. time zone, topic and notes, and a required academic-integrity agreement. Enforces a 24-hour lead time, a 60-day window and a per-slot tutor capacity.
- **Stripe Checkout** with a signed webhook (`/stripe/webhook`) as the source of truth, plus a check on the success redirect so clients see "Paid" right away. Unpaid or expired checkouts free their slot.
- **Client dashboard**: upcoming and past bookings, pay or cancel unpaid ones, meeting link once confirmed, profile and time zone.
- **Admin dashboard**: revenue, bookings waiting for a tutor, upcoming sessions; booking list with search and status filter; booking detail where you set status, meeting link and internal notes (confirming emails the client); per-service pricing and on/off switch.
- Emails to the client and admin when a booking is paid, and to the client when it's confirmed.
- Policies page (academic integrity, refunds, privacy, contact), which Stripe expects a business site to have.
- **Tutor profiles** (Admin > Tutors): credentials, years in practice, specialties and a "license verified" badge. Active tutors show on the Tutors page, the homepage and matching subject pages; the assigned tutor shows on the client's booking.
- **Reviews**: clients rate a session once it's marked Completed. Reviews stay hidden until you publish them in Admin > Reviews, and show as first name plus last initial.
- **First-session guarantee** switch (`FIRST_SESSION_GUARANTEE=true`) that updates the homepage, booking page and refund policy.

## Brand

Logo files are in `public/brand/` (`logo.svg`, `logo-light.svg` for dark backgrounds, `mark.svg` for icons). The palette:

| Role | Color |
|---|---|
| Ink (text, footer) | `#10233B` |
| Teal (primary) | `#0E7C7B` |
| Deep teal | `#0B5F63` |
| Mint (soft backgrounds) | `#E8F5F3` |
| Coral (buttons, highlights) | `#EF5A43` |
| Sand (page background) | `#FAF8F5` |
| Gold (star ratings) | `#F5A524` |

Font: Plus Jakarta Sans, loaded from Bunny Fonts.

## Pricing

Hourly rates by tier, set in `.env` (cents):

| Tier | Default | Examples |
|---|---|---|
| Foundation | $45/hr | GED, TEAS, HESI A2, CNA, NNAAP |
| Licensure | $60/hr | NCLEX-PN/RN, ADN, BSN, RN-to-BSN, BLS, ACLS |
| Advanced | $80/hr | MSN, NP tracks, CRNA, CCRN, CEN |
| Doctoral | $100/hr | DNP, BSN-to-DNP, PhD |

Any service can be moved to another tier or given its own rate in **Admin > Services and pricing**. The price is locked onto the booking when it's created.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# fill in DB_*, MAIL_*, STRIPE_*, ADMIN_EMAIL and ADMIN_PASSWORD in .env
php artisan migrate --seed
```

`db:seed` loads the catalog and creates the admin login from `ADMIN_EMAIL` / `ADMIN_PASSWORD`. It's safe to re-run. To make another existing user an admin: `php artisan everwell:make-admin someone@example.com`.

Local development: `php artisan serve`, then open http://127.0.0.1:8000.

### Stripe

1. In the Stripe Dashboard, copy your API keys into `STRIPE_KEY` and `STRIPE_SECRET` (use test keys first).
2. Add a webhook endpoint at `https://everwellnursingtutor.com/stripe/webhook` listening for `checkout.session.completed`, `checkout.session.async_payment_succeeded`, `checkout.session.async_payment_failed` and `checkout.session.expired`. Put its signing secret in `STRIPE_WEBHOOK_SECRET`.
3. For local testing: `stripe listen --forward-to 127.0.0.1:8000/stripe/webhook` and use card `4242 4242 4242 4242`.

Refunds are issued from the Stripe Dashboard; then set the booking to "Refunded" in admin.

### Production checklist

- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://everwellnursingtutor.com`
- Configure a real mailer (SMTP, Postmark, SES, etc.) in `MAIL_*`
- Add the scheduler cron so stale unpaid bookings are released: `* * * * * php /path/to/artisan schedule:run`
- Point the web server's document root at `public/`

## Tests

```bash
php artisan test
```

Feature tests cover the catalog, registration, booking validation and slot capacity, Stripe checkout and webhook handling (with signature checks), access control and the admin screens. Stripe calls are replaced by a fake gateway in tests.

## Academic integrity

The site is positioned as tutoring, exam prep and coaching. Clients must accept a policy that the team does not complete graded assignments or sit exams for them. Keep it that way: it's required by most schools' honor codes and by Stripe's restricted-business rules, and Stripe can close accounts that sell completed coursework.
