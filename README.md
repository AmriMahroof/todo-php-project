# Todo Task App — PHP + MySQL + HTML/CSS/Vanilla JS (Dockerized)

## What this project contains
- **Backend**: PHP (apache) REST-like endpoints under `/api` using PDO.
- **Database**: MySQL initialized with schema for `task` table.
- **Frontend**: Static SPA (HTML/CSS/vanilla JS) served by Nginx. Nginx proxies `/api` to the PHP backend so the browser can call same-origin paths.
- **Docker**: `docker-compose.yml` boots 3 containers: `db`, `backend`, and `frontend`.
- **Tests**: Basic integration test script `tests/api_tests.sh` using `curl`.

## Quick start
Make sure you have Docker and docker-compose installed on your Linux machine.

1. From the project root, build and start:
```bash
docker-compose up --build
```

2. Open the frontend in your browser:
- http://localhost:8080

3. API endpoints (for reference):
- `GET /api/tasks.php` — returns latest 5 non-completed tasks (JSON)
- `POST /api/tasks.php` — create task (JSON body: { "title": "...", "description": "..." })
- `POST /api/done.php` — mark task done (JSON body: { "id": 123 })

## Running tests
After the services are up (wait a few seconds for DB to initialize), run:
```bash
./tests/api_tests.sh
```

This script uses `curl` to create a task, list tasks, mark it done, and verify behavior.

## Notes / design choices
- The Nginx frontend proxies `/api` to the backend (`http://backend:80`) so the browser uses the same origin.
- Database credentials are simple for the assessment: root/password and database `todos`. Change `.env` as needed.
- The schema is in `init_db/init.sql`.

Enjoy — feel free to ask for changes (e.g., add PHPUnit tests, Docker healthchecks, or prettier UI).
