# Backend Architecture (Framework-Independent Core)

## Layers

- `App\Domain`
  - Pure business concepts and rules.
  - No Symfony, Doctrine, or infrastructure dependencies.
- `App\Application`
  - Use-cases and ports (interfaces) that orchestrate domain behavior.
  - Depends only on `Domain`.
- `App\Infrastructure`
  - Adapters that implement `Application` ports (clock, persistence, auth, etc.).
  - Allowed to depend on Symfony/Doctrine/external libraries.
- `App\UI\Http`
  - HTTP delivery layer (controllers, request/response mapping).
  - Calls `Application` use-cases.

## Dependency Direction

- `UI -> Application -> Domain`
- `Infrastructure -> Application` (implements ports)
- `Domain` must not depend on other layers.

## Current Example Slice

- `GET /api/health`
  - UI controller: `App\UI\Http\Controller\Api\HealthController`
  - Use-case: `App\Application\Health\GetHealthReport`
  - Domain model: `App\Domain\Health\HealthReport`
  - Infrastructure adapters:
    - `App\Infrastructure\Common\SystemClock`
    - `App\Infrastructure\Health\ConfigServiceNameResolver`
