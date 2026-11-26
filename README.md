# Brightboard

Laravel 9 API starter with PHP 8.2, Nginx, MySQL, and Redis. The local Docker
environment includes a Redis queue worker and initializes the app key and
database on first start.

## Run locally

Requires Docker Engine and the Docker Compose plugin.

```sh
docker compose up --build
```

Open [http://localhost:8080](http://localhost:8080) to see Laravel's welcome
page. Stop the services with `Ctrl+C`.

The Compose file uses development-only database credentials. Do not reuse them
outside local development.

## Laravel version note

This project intentionally uses Laravel 9 as requested. Laravel 9 is no longer
security-supported. Composer reports seven advisories for `laravel/framework`,
including a critical authentication-bypass advisory (CVE-2026-114509).
Composer is configured not to block dependency installation so the requested
stack can build; the advisories are still reported. Do not expose this starter
outside local development or use it with customer data. Upgrade to a supported
Laravel release before adding authentication or account-scoped data.


// run tests
// docker compose exec app php artisan test


// permission denied fix
// chmod -R a+rX app database routes tests



Mailing List

Problem Statement
Design and build a backend service that sends one plain-text message to every email address in an uploaded CSV, lets the client track progress, and tells the client when it's done.
Think of it as a tiny version of a bulk email product. The client is a browser-based web app: a user uploads the CSV and types the message there, and the app calls your API.

Items to cover
Takes a list of emails (in CSV format) and a simple text (which, as a client of the API, wants to send out to all the emails in the list provided).
Client should be able to track the progress of the task
Client should be notified upon the completion of the task


statuses
--------
processing | delivered | failed





email_delivery_logs
-------------------
id | email | status | text | csv_id
123 rohit3nov@gmail | pending  | 12
123 rohit3nov@gmail | pending   | 12
123 rohit3nov@gmail | pending   | 12
123 rohit3nov@gmail | pending  | 12



processed_csv
-------------
id | csv_name | created_at | text
12 | emai_first_draft.csv | 435435 |  hi there guys


NODE JS API
--------
// crate csv entry

// LOOP TRHOUGH EMAILS

// process csv in batches of 1000

stream on csv
redis QUEUE


QUEUE
BACKGROUND WORKER POOL


worker would get the email and text
email the text to that email
update the status in table






