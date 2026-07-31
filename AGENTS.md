# AGENTS.md

This file defines the rules and conventions that human contributors and AI coding agents (GitHub Copilot, Claude, GPT-based tools, etc.) must follow when working on **aicrion/container**.

## Project Overview

Aicrion Container is a PSR-11 compatible dependency injection container for PHP 8.5+. Its defining feature is a **lifecycle-based injection model** (`instantiate -> injectDependencies -> onReady`) that solves circular dependency graphs without relying purely on proxy generation.

- Namespace root: `Aicrion\Container`
- Repository: https://github.com/aicrion/container-php
- License: MIT
- Minimum PHP version: 8.5

## Architecture Rules

1. **Pipeline-first resolution.** All resolution behavior must be implemented as a `Aicrion\Container\Pipeline\Stage`. Never add resolution logic directly into `Container::make()` — extend the pipeline instead.
2. **Immutability for definitions.** `ServiceDefinition` and similar value objects must remain immutable (`readonly` properties, `with*()` clone methods for mutation).
3. **No global/static state.** The container must remain fully instantiable and testable in isolation. Do not introduce singletons at the language level (static caches, globals).
4. **Circular dependencies are first-class.** Any new feature touching instantiation must preserve the "building stack + partial instance registry" mechanism in `InstantiationStage`. Do not regress circular dependency support.
5. **Proxies must be documented.** Any lazy-loading or proxy-generation mechanism must be described in `docs/lazy-loading.md`, including exactly when the real object is instantiated.
6. **PSR-11 compliance is non-negotiable.** `has()` and `get()` semantics must always match the PSR-11 contract. `get()` may throw `ServiceNotFoundException` (implements `NotFoundExceptionInterface`); it must never throw for existing-but-unresolvable services without wrapping in `ContainerException`.
7. **Attributes live in `src/Attributes`.** Each attribute class must be `final`, carry an explicit `#[Attribute(...)]` target declaration, and include a PHPDoc block describing its purpose and valid targets.
8. **Exceptions must be actionable.** Every exception in `src/Exceptions` must explain: (a) what happened, (b) the relevant dependency chain/context, (c) a concrete suggestion for how to fix it. Follow the existing static-factory pattern (`ExceptionClass::for(...)`).

## Coding Conventions

- `declare(strict_types=1);` at the top of every PHP file, no exceptions.
- Use `final class` by default. Only omit `final` for classes explicitly designed for extension (`Service`, interfaces).
- Use constructor property promotion and `readonly` properties wherever the value does not need to mutate after construction.
- Prefer typed properties and typed return values everywhere; avoid `mixed` unless genuinely polymorphic (e.g., resolved service values).
- Use enums (`Lifetime`) instead of string/int constants for closed sets of values.
- Follow PSR-12 formatting. 4-space indentation, one class per file, `namespace` matching directory structure exactly (PSR-4).
- Public API methods must have PHPDoc when generics-style typing adds clarity (e.g., `@param array<string> $ids`).
- Avoid unnecessary comments; code should be self-explanatory through naming. Reserve comments for *why*, not *what*.

## Testing Rules

- Every public API change requires a corresponding PHPUnit test in `tests/`.
- Test files mirror the feature they cover (e.g., `CircularDependencyTest.php`, `LazyLoadingTest.php`) — do not dump unrelated assertions into existing test classes.
- Shared fixtures belong in `tests/Fixtures.php`; do not duplicate fixture classes across test files.
- Circular dependency fixes must include a regression test reproducing the exact cycle that was broken.
- Performance-sensitive changes (anything touching `Container::make()` or pipeline stages) should be validated against `tests/PerformanceTest.php` thresholds; do not loosen thresholds without justification in the PR description.
- Run `composer test` locally before opening a PR. CI (`.github/workflows/tests.yml`) must pass on PHP 8.5.

## Contribution Rules

1. Open an issue describing the problem or feature before submitting large PRs.
2. Keep PRs focused: one architectural concern per PR (e.g., don't mix a new attribute with a pipeline refactor).
3. Update relevant documentation in `docs/` whenever public behavior changes. Undocumented public API changes will not be merged.
4. Update `README.md` examples if the change affects the primary usage pattern shown there.
5. Follow [Conventional Commits](https://www.conventionalcommits.org/) style for commit messages (`feat:`, `fix:`, `docs:`, `test:`, `refactor:`).
6. All contributions are made under the MIT license of this repository.

## AI Development Instructions

When an AI agent (Copilot, Claude Code, etc.) is asked to modify this codebase:

- Read this file and `.github/copilot-instructions.md` fully before generating code.
- Never invent new namespaces outside `Aicrion\Container\*`.
- Never bypass the pipeline to "quickly fix" resolution behavior — always add or modify a `Stage`.
- When adding an attribute, always add: the attribute class, a usage example in `docs/attributes.md`, and a test in `tests/AttributeInjectionTest.php` or a new dedicated test file.
- When fixing a bug, always add a regression test in the same PR/commit that reproduces the original failure.
- Prefer extending existing exception classes' static factory pattern over introducing ad-hoc `throw new \Exception(...)` calls.
- Do not add third-party dependencies beyond `psr/container` without explicit maintainer approval — this library's value proposition includes minimal footprint.
- Generated code must pass `composer test` and follow the coding conventions above before being proposed.
