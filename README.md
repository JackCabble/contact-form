# Contact Form Application

## Prerequisites

- DDEV: [Install DDEV](https://ddev.readthedocs.io/en/stable/users/install/ddev-installation/)
- Docker Desktop

## Setup

```bash
cd contact-form
ddev start
ddev artisan migrate
ddev npm run build
```

## Running

```bash
ddev start
```

Access the app at [http://contact-form.ddev.site](http://contact-form.ddev.site)

- Frontend: `/contact` - Contact form
- Admin: `/admin/contact` - View all enquiries

## Improvements

**Future improvements:**
- Add ability to email enquiry user within admin panel
- Pagination and advanced filtering on admin list
- CSV/PDF export functionality
- Add audit logging

**Flags:**
- No protection against spam submissions
- No email sent when enquiries are received