# Quick Notes & Tasks (HTML / CSS / PHP)

A lightweight, zero-database task and note manager built with semantic **HTML5**, responsive **CSS3**, and **PHP 8+**, storing items locally in a `notes.json` file.

## Features

- **Create, complete, and delete tasks** using clean `POST`-Redirect-`GET` form handling.
- **Category tags** (`General`, `Study`, `Code`, `Personal`) with timestamps.
- **XSS-safe output** via `htmlspecialchars()` on all user-submitted fields.
- **Zero database setup**—automatically creates and updates `notes.json`.

## Run Locally

Start PHP's built-in development server from the project folder:

```bash
php -S localhost:8000
