# Django Girls Sierra Leone - Community Platform

A modern community and organisation management platform for Django Girls Sierra Leone.

## Project Structure

```text
django-girls-sl/
├── index.php               # Public landing page
├── login.php               # Member & admin login
├── signup.php              # Member registration
├── logout.php              # Session logout
├── dashboard.php           # Personalized member dashboard
├── events.php              # Events & workshops catalog and registration
├── resources.php           # Learning resource library & progress tracker
├── community.php           # Community discussion forum
├── topic.php               # Forum topic & replies
├── mentors.php             # 1-on-1 mentorship hub
├── members.php             # Member & mentor directory
├── member.php              # Public member profile
├── profile.php             # Profile & avatar settings
├── notifications.php       # Member notifications center
├── contact.php             # Contact page
├── portfolio.html          # Project portfolio / About page
├── config.php              # Database (SQLite PDO + Supabase client), auth & CSRF helpers
├── admin/                  # Admin console (index.php, announcements.php, reports.php, settings.php)
├── includes/               # Shared header.php and footer.php
├── assets/                 # Stylesheets (style.css) and SVG banners
├── uploads/avatars/        # Preset and uploaded member avatars
├── database/               # Supabase SQL schemas and migrations
└── data/                   # Auto-created local SQLite database (djangogirls.sqlite)
```

## Running Locally with XAMPP

1. Start **Apache** in XAMPP.
2. Open `http://localhost/django-girls-sl/` in your browser.
3. The local SQLite database (`data/djangogirls.sqlite`) is created and seeded automatically on first request.

### Demo Accounts

- **Admin:** `admin@djangogirls.sl` / `Admin@12345`
- **Mentor:** `aminata@djangogirls.sl` / `Mentor@12345`
