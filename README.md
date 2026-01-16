# Symfony AI Platform

A Docker-based development platform combining Symfony API Platform, Vue.js frontend, CrewAI Python agents, and an MCP (Model Context Protocol) server.

## Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                         Docker Network                          │
├─────────────┬─────────────┬─────────────┬───────────┬──────────┤
│   nginx     │    php      │  database   │    pwa    │  crewai  │
│  (proxy)    │  (fpm)      │ (postgres)  │  (vue.js) │ (python) │
│  :8085      │  :9000      │  :5433      │  :5174    │  :8000   │
└─────────────┴─────────────┴─────────────┴───────────┴──────────┘
```

## Services

| Service | Technology | Internal Port | External Port | URL |
|---------|------------|---------------|---------------|-----|
| API | Symfony 8.0 + API Platform | 80 | 8085 | http://localhost:8085/api |
| PWA | Vue.js 3 + Vite + TypeScript | 5173 | 5174 | http://localhost:5174 |
| Database | PostgreSQL 16 | 5432 | 5433 | `postgresql://app:!ChangeMe!@localhost:5433/app` |
| PHP-FPM | PHP 8.4 | 9000 | - | Internal only |
| CrewAI | Python 3.12 + FastAPI | 8000 | 8000 | http://localhost:8000 |

## Quick Start

```bash
# Clone and start all services
docker compose up -d

# Check services status
docker compose ps

# View logs
docker compose logs -f
```

## MCP Server

The project includes a Model Context Protocol (MCP) server with CRM capabilities.

### Available Tools

| Tool | Description |
|------|-------------|
| `find_customer_by_contact` | Find a customer by email, phone, or name |
| `list_orders_for_customer` | List all orders for a customer |
| `get_invoice_for_customer` | Get invoices with totals for a customer |
| `find_notice_for_product` | Find product documentation by ID or name |
| `create_incident` | Create a support ticket for a customer |

### Using the MCP Server

#### Via STDIO (Command Line)

```bash
docker compose exec -T php bin/console mcp:server
```

#### Via HTTP

The MCP bundle also exposes an HTTP endpoint at `/_mcp`:

```bash
# Initialize
curl -X POST http://localhost:8085/_mcp \
  -H "Content-Type: application/json" \
  -d '{"jsonrpc":"2.0","id":1,"method":"initialize","params":{"protocolVersion":"2024-11-05","capabilities":{},"clientInfo":{"name":"test","version":"1.0"}}}'

# List tools
curl -X POST http://localhost:8085/_mcp \
  -H "Content-Type: application/json" \
  -d '{"jsonrpc":"2.0","id":2,"method":"tools/list","params":{}}'

# Call a tool
curl -X POST http://localhost:8085/_mcp \
  -H "Content-Type: application/json" \
  -d '{"jsonrpc":"2.0","id":3,"method":"tools/call","params":{"name":"find_customer_by_contact","arguments":{"contact":"jean"}}}'
```

#### MCP Protocol Examples

**Initialize connection:**
```bash
echo '{"jsonrpc":"2.0","id":1,"method":"initialize","params":{"protocolVersion":"2024-11-05","capabilities":{},"clientInfo":{"name":"test","version":"1.0"}}}' | docker compose exec -T php bin/console mcp:server
```

**List available tools:**
```bash
echo '{"jsonrpc":"2.0","id":2,"method":"tools/list","params":{}}' | docker compose exec -T php bin/console mcp:server
```

**Find a customer:**
```bash
echo '{"jsonrpc":"2.0","id":3,"method":"tools/call","params":{"name":"find_customer_by_contact","arguments":{"contact":"jean"}}}' | docker compose exec -T php bin/console mcp:server
```

**List customer orders:**
```bash
echo '{"jsonrpc":"2.0","id":4,"method":"tools/call","params":{"name":"list_orders_for_customer","arguments":{"customer_id":"C001"}}}' | docker compose exec -T php bin/console mcp:server
```

**Get customer invoices:**
```bash
echo '{"jsonrpc":"2.0","id":5,"method":"tools/call","params":{"name":"get_invoice_for_customer","arguments":{"customer_id":"C001"}}}' | docker compose exec -T php bin/console mcp:server
```

**Find product notices:**
```bash
echo '{"jsonrpc":"2.0","id":6,"method":"tools/call","params":{"name":"find_notice_for_product","arguments":{"product":"RTX"}}}' | docker compose exec -T php bin/console mcp:server
```

**Create a support incident:**
```bash
echo '{"jsonrpc":"2.0","id":7,"method":"tools/call","params":{"name":"create_incident","arguments":{"customer_id":"C001","subject":"Delivery issue","description":"Package not received","priority":"high"}}}' | docker compose exec -T php bin/console mcp:server
```

### Fake Data

The MCP server includes sample data:

**Customers:**
- C001: Jean Dupont (jean.dupont@email.com)
- C002: Marie Martin (marie.martin@email.com)
- C003: Pierre Bernard (pierre.bernard@email.com)

**Products:**
- PROD001: Laptop Stand
- PROD002: USB Hub
- PROD003: Wireless Mouse
- PROD004: Monitor 27"
- PROD005: Graphics Card RTX 4070

## CrewAI Service

Python-based AI agent orchestration using CrewAI framework.

### Endpoints

```bash
# Health check
curl http://localhost:8000/health

# Run a crew with a topic
curl -X POST http://localhost:8000/run \
  -H "Content-Type: application/json" \
  -d '{"topic": "AI trends in 2025"}'
```

### Configuration

Set your OpenAI API key in the root `.env` file:

```env
OPENAI_API_KEY=sk-your-key-here
OPENAI_MODEL_NAME=gpt-4
```

## API Platform

RESTful API built with Symfony and API Platform.

### Endpoints

- API Documentation: http://localhost:8085/api
- JSON-LD Context: http://localhost:8085/api/contexts/Entrypoint

### Console Commands

```bash
# Clear cache
docker compose exec php bin/console cache:clear

# List all commands
docker compose exec php bin/console list

# Run database migrations
docker compose exec php bin/console doctrine:migrations:migrate

# Create database schema
docker compose exec php bin/console doctrine:schema:create
```

## Vue.js Frontend

Modern frontend built with Vue.js 3, Vite, and TypeScript.

### Development

```bash
# Access the container
docker compose exec pwa sh

# Install dependencies
npm install

# Run development server (already running via docker compose)
npm run dev

# Build for production
npm run build
```

## Project Structure

```
.
├── api/                          # Symfony API Platform
│   ├── config/
│   │   ├── packages/
│   │   │   ├── ai.yaml          # AI bundle configuration
│   │   │   └── mcp.yaml         # MCP bundle configuration
│   │   └── routes.yaml
│   └── src/
│       ├── Controller/
│       │   └── ChatController.php    # AI chat endpoint
│       ├── Mcp/
│       │   └── Tool/            # MCP tools with attributes
│       └── Service/
│           ├── Ai/              # AI services (OpenAI, Anthropic)
│           └── Mcp/             # MCP client services
├── pwa/                          # Vue.js frontend
│   ├── src/
│   └── vite.config.ts
├── python/                       # CrewAI service
│   ├── main.py                  # FastAPI application
│   ├── crew.py                  # CrewAI agents
│   └── requirements.txt
├── docker/
│   ├── nginx/
│   │   └── default.conf
│   └── php/
│       └── Dockerfile
├── docker-compose.yml
└── README.md
```

## Environment Variables

### Root `.env`

```env
OPENAI_API_KEY=sk-your-key-here
OPENAI_MODEL_NAME=gpt-4
```

### API `.env`

```env
DATABASE_URL="postgresql://app:!ChangeMe!@database:5432/app?serverVersion=16&charset=utf8"
OPENAI_API_KEY=sk-your-key-here
```

## Development

### Rebuilding Services

```bash
# Rebuild PHP container
docker compose build php

# Rebuild all containers
docker compose build

# Restart with fresh containers
docker compose down && docker compose up -d
```

### Installing PHP Packages

```bash
docker compose exec php composer require package-name
```

### Installing NPM Packages

```bash
docker compose exec pwa npm install package-name
```

### Database Operations

```bash
# Connect to PostgreSQL
docker compose exec database psql -U app -d app

# Create migration
docker compose exec php bin/console make:migration

# Run migrations
docker compose exec php bin/console doctrine:migrations:migrate
```

## Troubleshooting

### Port Already in Use

If a port is already allocated, modify `docker-compose.yml`:

```yaml
services:
  nginx:
    ports:
      - "8086:80"  # Change 8085 to another port
```

### Cache Issues

```bash
docker compose exec php bin/console cache:clear
docker compose exec php bin/console cache:warmup
```

### View Container Logs

```bash
# All services
docker compose logs -f

# Specific service
docker compose logs -f php
docker compose logs -f nginx
```

### Composer Memory Issues

```bash
docker compose exec php php -d memory_limit=-1 /usr/bin/composer install
```

## License

Proprietary
