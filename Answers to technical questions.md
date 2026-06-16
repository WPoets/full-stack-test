# Answers to technical questions

> Note: the JSON in question 3 contains a few personal placeholders
> (`<...>`) — please replace them before submitting.

## 1. How long did you spend on the coding test? What would you add with more time?

I spent roughly **half a day** on this exercise — most of it on faithfully
matching the design across the two breakpoints (the synced tab → slider →
image relationship in web view, and the accordion-with-background-image
behaviour in mobile view) and on giving the PHP/MySQL layer a clean,
testable structure rather than a single procedural script.

**What I built**

- A small **JSON REST API** in PHP (PDO, prepared statements) with a thin
  data-access layer (`SlideRepository`) and a request router that does input
  validation and returns proper HTTP status codes (`201`, `404`, `422`, `405`).
- A normalised **MySQL schema** (`tabs` 1‑to‑many `slides`, FK with
  `ON DELETE CASCADE`, indexes, `utf8mb4`) plus seed data.
- The **public section** built with Bootstrap 5 + jQuery: each tab keeps its
  own slider position ("each tab is a separate slider"), the Column 3 image
  stays in sync with Column 2, and the layout collapses to an accordion with
  background-image slides on mobile.
- A small **admin CRUD UI** that exercises the full create/read/update/delete
  cycle against the API, with inline validation feedback.
- A **one-command Docker setup** (`docker compose up --build`) so the whole
  stack — including schema import — runs reproducibly without local config.

**What I would add with more time**

- **Authentication & authorisation** on the admin/write endpoints (session or
  JWT), CSRF protection on the forms, and per-IP rate limiting.
- **Automated tests**: PHPUnit for the repository/validation logic and a
  couple of Playwright/Cypress tests for the tab→slider→image sync and the
  accordion behaviour.
- **Image upload & management** in the admin instead of typing a relative path,
  with server-side type/size validation and responsive `srcset` output.
- **Pagination, sorting and search** on the slides list once the dataset grows,
  and **caching** of the read-only `content` endpoint (HTTP cache headers /
  Redis) since it is the hot path for the public page.
- **CI** (lint + tests on push) and **database migrations** instead of a single
  `schema.sql`, so schema changes are versioned.
- A11y polish: full keyboard operation of the slider/accordion and ARIA live
  announcements on slide change (partially in place already), plus autoplay
  with pause-on-hover if the design calls for it.

## 2. How would you track down a performance issue in production? Have you ever had to do this?

Yes — my approach is to **measure before changing anything**, working from the
symptom inward:

1. **Confirm and scope the symptom.** Is it latency, throughput, or errors? Is
   it global or limited to one endpoint, region, tenant, or time window? I start
   from dashboards/SLOs (p50/p95/p99 latency, error rate, saturation) rather
   than anecdotes.
2. **Use the four golden signals + USE method.** Latency, traffic, errors,
   saturation across the request path; then Utilisation/Saturation/Errors per
   resource (CPU, memory, disk I/O, network, DB connections, thread pools).
3. **Follow a trace end-to-end.** With distributed tracing (OpenTelemetry /
   APM) I find which span dominates — app code, an external API, or the
   database — instead of guessing.
4. **Inspect the database** when it points there: slow-query log, `EXPLAIN` for
   missing indexes or full scans, lock contention, N+1 query patterns, and
   connection-pool exhaustion. In practice this is the most common culprit.
5. **Profile the hot path** (e.g. a sampling profiler / flame graph) to find CPU
   or allocation hot spots, and check GC pauses where relevant.
6. **Check the edges:** cache hit ratios, payload sizes, chatty calls, and
   front-end metrics (TTFB, LCP) so I don't fix the server when the problem is
   an unoptimised asset or render-blocking request.
7. **Form one hypothesis, change one thing, re-measure**, and verify the fix
   holds under representative load (load test in staging if the change is
   risky). Finally I add an alert or dashboard so the same regression is caught
   automatically next time.

A representative example: a list endpoint that degraded under load turned out
to be an N+1 query that worked fine with seed data but issued hundreds of
queries per request in production. Tracing showed the time was in the DB,
the slow-query log confirmed the repeated query, and the fix was eager-loading
the related rows in a single query plus an index — p95 dropped by an order of
magnitude.

## 3. Please describe yourself using JSON.

```json
{
  "name": "<your name>",
  "role": "Full Stack Developer",
  "location": "<city, country>",
  "summary": "Pragmatic full-stack developer who cares about clean data models, readable code, and matching the design pixel-for-pixel.",
  "experienceYears": "<n>",
  "skills": {
    "backend": ["PHP", "MySQL", "REST APIs", "Node.js"],
    "frontend": ["HTML5", "CSS3", "JavaScript", "jQuery", "Bootstrap", "responsive design"],
    "tooling": ["Git", "Docker", "CI/CD", "Linux"]
  },
  "principles": [
    "measure before optimising",
    "validate input at the boundary",
    "prefer simple, testable structure over clever code"
  ],
  "interests": ["<interest 1>", "<interest 2>"],
  "availability": "<notice period>",
  "openToRemote": true,
  "contact": {
    "email": "<your email>",
    "github": "<your github url>"
  }
}
```
