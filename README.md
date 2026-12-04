# KyoKyu Content Planner

A web app for planning social media content: record each piece's title, platform, type,
status, publish date, priority, and notes, then manage everything from a dashboard,
a calendar, and a searchable table.

![Dashboard](docs/screenshots/dashboard.png)

## Features

- **Dashboard**: content count per status, monthly calendar (list view on mobile), and the
  next five upcoming items
- **All Content**: live search by title or platform, status tabs, sorting by date,
  priority, or most recent
- **Filter**: server-side filtering by platform, status, date range, and priority
- **Add / Edit**: form with client-side validation (jQuery), a confirmation dialog before
  saving, and the same rules re-checked on the server
- **Delete**: confirmation dialog; data is only removed through a POST request
- Responsive layout with a collapsible sidebar on small screens

## Tech stack

PHP 8.1+ (mysqli with prepared statements) · MySQL / MariaDB · Bootstrap 5.3 ·
Bootstrap Icons · jQuery 3.7 · FullCalendar 6

## Getting started

1. Clone this repository into your web server folder (for XAMPP: `htdocs`).
2. Import `database/contentplanner.sql` in phpMyAdmin. It creates the `contentplanner`
   database, the `content` table, and sample data.
3. Copy `config.example.php` to `config.php` and fill in your MySQL username and password.
4. Start Apache and MySQL, then open `http://localhost/<folder-name>/`.

The pages load Bootstrap, jQuery, FullCalendar, and the Inter font from CDNs, so an
internet connection is needed for the full styling.

## Project structure

```text
├── index.php                 Dashboard: stats, calendar, upcoming list
├── view.php                  All content: search, status tabs, sorting
├── filter.php                Server-side filters
├── add.php / edit.php        Create and update content
├── delete.php                Delete confirmation (POST only)
├── db_connect.php            Database connection (reads config.php)
├── config.example.php        Configuration template (config.php is git-ignored)
├── includes/
│   ├── functions.php         Escaping, validation, flash messages, helpers
│   ├── header.php            <head>, sidebar menu, top bar
│   ├── footer.php            Scripts and toast notifications
│   ├── content_form.php      Form shared by add and edit
│   └── content_table.php     Table shared by view and filter
├── assets/
│   ├── css/styles.css        Theme on top of Bootstrap
│   └── js/validate.js        Form validation, confirm dialog, table search
├── database/contentplanner.sql
└── docs/screenshots/
```

## Security notes

- Every query that uses user input goes through **prepared statements**. The sort column
  in `view.php` cannot be a bound parameter, so it is limited to a whitelist.
- All output is escaped with `htmlspecialchars` (`e()` helper) to prevent XSS.
- Input is validated in the browser **and** on the server, because client-side checks can
  be bypassed.
- Database credentials live in `config.php`, which is never committed.
- Connection errors are written to the server log; users only see a generic message.

## License

MIT
