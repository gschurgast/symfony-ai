# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Full-stack application with API Platform (Symfony) backend, Vue.js frontend, and CrewAI agents service, containerized with Docker.

## Project Structure

```
.
├── api/          # Symfony API Platform backend (PHP 8.4)
├── pwa/          # Vue.js 3 frontend (TypeScript, Vite)
├── python/       # CrewAI agents service (Python 3.12)
└── docker/       # Docker configuration files
```

## Docker Commands

```bash
# Start all services
docker compose up -d

# Stop all services
docker compose down

# Rebuild containers
docker compose build php
docker compose build crewai

# View logs
docker compose logs -f
docker compose logs -f crewai

# Access containers
docker compose exec php sh
docker compose exec crewai bash
```

## API (Symfony/API Platform)

```bash
# Run commands in PHP container
docker compose exec php composer install
docker compose exec php bin/console cache:clear
docker compose exec php bin/console doctrine:migrations:migrate
docker compose exec php bin/console doctrine:schema:update --force

# Create database migration
docker compose exec php bin/console make:migration

# Create API resource entity
docker compose exec php bin/console make:entity --api-resource

# Run tests
docker compose exec php bin/phpunit
```

API accessible at: http://localhost:8085/api

## PWA (Vue.js)

```bash
# Install dependencies (runs automatically in Docker)
cd pwa && npm install

# Development server (runs automatically in Docker)
npm run dev

# Build for production
npm run build

# Type check
npm run type-check
```

PWA accessible at: http://localhost:5174

## CrewAI (Python)

```bash
# Access container
docker compose exec crewai bash

# Install new dependencies
docker compose exec crewai pip install <package>

# Run crew manually
docker compose exec crewai python -c "from crew import ExampleCrew; print(ExampleCrew().run('AI'))"
```

CrewAI API accessible at: http://localhost:8000

### Endpoints
- `GET /health` - Health check
- `POST /run` - Run the crew with a topic
  ```json
  {"topic": "artificial intelligence"}
  ```

### Crew Structure
- `crew.py` - Crew definition with agents and tasks
- `main.py` - FastAPI server exposing the crew

## Database

PostgreSQL 16 running in Docker.
- Host (from container): `database`
- Port (external): `5433`
- Database: `app`
- User: `app`
- Password: `!ChangeMe!`

## Environment Variables

Configure in `.env` at project root:
```
OPENAI_API_KEY=your-api-key
OPENAI_MODEL_NAME=gpt-4o-mini
```

For Symfony, also configure `api/.env.local`:
```
OPENAI_API_KEY=your-api-key
```

## Architecture

- **Backend**: API Platform 4 on Symfony 8.0, following REST/JSON-LD conventions
- **Frontend**: Vue.js 3 with Composition API, TypeScript, Vite
- **Database**: PostgreSQL with Doctrine ORM
- **AI (PHP)**: Symfony AI Bundle for LLM integration
- **AI (Python)**: CrewAI for multi-agent workflows
