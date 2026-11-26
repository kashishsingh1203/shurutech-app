# Backend Engineering & Laravel Conventions

## General Rules
- Stick strictly to the design, schema, and API contracts I specify. Do not add unrequested features, abstractions, or boilerplate.
- Use PHP 8.2+ features: strict types (`declare(strict_types=1);`), typed properties, constructor property promotion, and backed Enums where appropriate.

## Architecture
- Keep Controllers thin: accept a FormRequest, delegate to a Service class (`app/Services`), and return a `JsonResource` or JSON response.
- Put business rules, domain invariants, and multi-step writes inside dedicated Service classes.
- Never put business logic inside Models or Controllers.

## Database & Eloquent
- Wrap multi-table or state-changing writes in `DB::transaction()`.
- Always eager load relationships (`with()`) to prevent N+1 queries.
- Define explicit `$fillable`, `casts()`, and reusable query scopes on Models.
- In migrations, always add foreign key constraints and indexes on columns used in lookups, filters, or sorting.

## APIs, Validation & Errors
- Validate all incoming payloads using dedicated `FormRequest` classes.
- Use `JsonResource` classes for response formatting so internal DB columns don't leak.
- Return accurate HTTP status codes: `200`, `201`, `204`, `400`, `404`, `409` (business rule conflict), `422` (validation).
- Throw meaningful custom exceptions for domain errors; never swallow exceptions silently.

## Testing
- Write PHPUnit Feature tests (`tests/Feature`) using `RefreshDatabase`.
- Cover: happy path, validation errors (422), missing resources (404), and key business-rule edge cases.