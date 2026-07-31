# GitHub Copilot Instructions — Aicrion Container

You are assisting on **aicrion/container**, a PSR-11 dependency injection container for PHP 8.5+.

## Conventions

- `declare(strict_types=1);` at the top of every PHP file.
- Namespace root: `Aicrion\Container`.
- Prefer `final` classes unless designed for extension (`Service`, `ContainerInterface`).
- Use constructor property promotion and `readonly` properties wherever possible.
- Follow existing exception patterns in `src/Exceptions` — exceptions must explain what happened, the dependency chain, and how to fix it.
- New resolution behavior should be implemented as a `Pipeline\Stage`, not bolted onto `Container` directly.
- All public API changes require corresponding PHPUnit tests in `tests/`.
- All new attributes go in `src/Attributes` and must have PHPDoc explaining their target and purpose.

## Do not

- Do not introduce global/static state.
- Do not add proxy code generation without documenting it in `docs/lazy-loading.md`.
- Do not break PSR-11 `has()`/`get()` semantics.
