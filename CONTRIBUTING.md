# Contributing to Aicrion Container

Thank you for considering a contribution! Please read [AGENTS.md](AGENTS.md) first — it defines the architecture rules, coding conventions, and testing requirements that all contributions must follow.

## Workflow

1. Fork the repository and create a feature branch.
2. Install dependencies: `composer install`.
3. Make your change, following the conventions in [AGENTS.md](AGENTS.md).
4. Add or update tests in `tests/`.
5. Run the full suite: `composer test`.
6. Run static analysis: `composer analyse`.
7. Update documentation in `docs/` if public behavior changed.
8. Open a pull request with a clear description of the problem and solution.

## Commit style

This project follows [Conventional Commits](https://www.conventionalcommits.org/):

- `feat: add scoped service resolution`
- `fix: resolve circular dependency edge case with lazy proxies`
- `docs: clarify lifecycle hook ordering`
- `test: add coverage for tagged services`

## Code of Conduct

Be respectful, constructive, and collaborative. Disagreements about design should be resolved through discussion in issues/PRs, referencing the architectural principles in [AGENTS.md](AGENTS.md).
