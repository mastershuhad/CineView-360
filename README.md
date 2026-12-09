# CineView 360

A web-based cinema booking system featuring interactive seat selection and 3D theatre visualization.

## Technology Stack

- HTML5, CSS3 and JavaScript
- PHP 8.4
- Apache Web Server
- MySQL 8.4
- phpMyAdmin
- Three.js
- SVG
- Docker and Docker Compose
- Git and GitHub

## Prerequisites

Install the following software:

- Git
- Docker Desktop
- Visual Studio Code

PHP, Apache, MySQL and phpMyAdmin do not need to be installed separately.

## Development Environment Setup

### 1. Clone the repository

```bash
git clone https://github.com/mastershuhad/CineView-360.git
cd CineView-360
```

### 2. Start Docker Desktop

Ensure the Docker Engine is running.

### 3. Create the environment configuration

Windows CMD:

```cmd
copy .env.example .env
```

PowerShell:

```powershell
Copy-Item .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

### 4. Build and start the containers

```bash
docker compose up -d --build
```

### 5. Verify the containers

```bash
docker compose ps
```

### 6. Access the application

- Web application: http://localhost:8000
- phpMyAdmin: http://localhost:8081

### 7. Database configuration

- Database host: db
- Database port: 3306
- Database name: cineview360
- Username: cineview_user
- Password: Use DB_PASSWORD from your local .env file.

## Project Structure

```text
CineView-360/
├── docker/
│   └── php/
│       └── Dockerfile
├── database/
│   └── init.sql
├── src/
│   └── index.php
├── compose.yaml
├── .env.example
├── .gitignore
└── README.md
```

## Useful Docker Commands

| Command | Description |
|---|---|
| docker compose up -d | Start containers |
| docker compose stop | Stop containers |
| docker compose start | Start stopped containers |
| docker compose ps | Check container status |
| docker compose logs | View container logs |
| docker compose up -d --build | Rebuild and start |
| docker compose down | Remove containers and network |

## Development Guidelines

- Keep Docker Desktop running during development.
- Place application source files inside the src directory.
- Use individual feature branches for development.
- Create pull requests before merging into main.
- Never commit the .env file.
- Use .env.example as the shared configuration template.
- Share database schema changes through version-controlled SQL files.
- Avoid docker compose down -v unless intentionally deleting the local database.

## Troubleshooting

If a port is unavailable, change APP_PORT or PMA_PORT in your local .env file and restart Docker Compose.

Each team member has an independent local database. Database records are not automatically synchronized through GitHub.

## Development Team

CineView 360 — Web Programming II Group Project

Docker development environment configured by Member 2 — Shuhad.