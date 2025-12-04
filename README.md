# Roxnor PHP MVC Application

A simple web application built with pure PHP (no frameworks) following MVC architecture, OOP principles, and PSR-4 autoloading. It features user authentication, a validated submission form, and reporting capabilities.

## Features

- **Authentication**: User registration and login with password hashing.
- **Submission System**: 
  - AJAX-based submission.
  - Frontend (JS) and Backend (PHP) validation.
  - Dynamic item addition.
  - Rate limiting (one submission per 24 hours via cookie).
  - Data hashing (SHA-512).
- **Reporting**: View submissions filtered by date range and user.
- **Architecture**: MVC, Singleton Database, Router, Base Controller.
- **Infrastructure**: Dockerized (PHP 8.2, Apache, MySQL 8.0).

## Requirements

- Docker & Docker Compose

## How to Run

1. **Clone the repository** (if not already).
2. **Start the containers**:
   ```bash
   docker-compose up -d
   ```
3. **Access the application**:
   - Web App: [http://localhost:8080](http://localhost:8080)
   - PhpMyAdmin: [http://localhost:8081](http://localhost:8081) (Server: `db`, User: `user`, Password: `password`)

## Project Structure

```
roxnor/
├── app/
│   ├── Controllers/   # Request handlers
│   ├── Core/          # Framework core (Router, Database, Controller)
│   ├── Models/        # Data access layer
│   └── Views/         # HTML templates
├── docker/            # Docker config & Schema
├── public/            # Web root (index.php, assets)
├── vendor/            # Composer dependencies
├── composer.json      # PSR-4 Autoloading
└── docker-compose.yml # Service orchestration
```

## Database Schema

- **users**: Stores user credentials.
- **submissions**: Stores form data with `hash_key` and `entry_at`.

## Validation Rules

- **Amount**: Numbers only.
- **Buyer**: Alphanumeric + spaces, max 20 chars.
- **Receipt ID**: Text only.
- **Items**: Text only.
- **Note**: Max 30 words.
- **City**: Text and spaces.
- **Phone**: Numbers only (880 prepended).
