# Contributing to Laravel UseCase

Thank you for considering contributing to Laravel UseCase! This document provides guidelines and instructions for contributing to the project.

## Code of Conduct

Please be respectful and constructive in all interactions with the project and its community.

## Getting Started

1. Fork the repository
2. Clone your fork: `git clone https://github.com/your-username/laravel-usecase.git`
3. Install dependencies: `composer install`
4. Create a new branch: `git checkout -b feature/your-feature-name`

## Coding Standards

This project follows strict coding standards to ensure code quality and maintainability.

### Code Style

We use **Laravel Pint** for code formatting with additional rules for consistency:

- PSR-12 compliance
- Short array syntax `[]`
- Single quotes for strings
- Strict types declaration
- Alphabetically ordered imports
- Trailing commas in multiline arrays, arguments, and parameters

**Check formatting:**
```bash
composer format:check
```

**Auto-fix formatting:**
```bash
composer format
# or
composer fix
```

### Static Analysis

We use **PHPStan** at level 8 (maximum strictness) with Larastan for Laravel-specific rules.

**Run static analysis:**
```bash
composer analyse
```

**Generate baseline (if needed):**
```bash
composer analyse:baseline
```

### Testing

All code changes must include tests. We use **Pest** for testing.

**Run tests:**
```bash
composer test
```

**Run tests with coverage:**
```bash
composer test:coverage
```

**Run unit tests only:**
```bash
composer test:unit
```

### Run All Quality Checks

Before submitting a pull request, run all quality checks:

```bash
composer check
```

This will run:
1. Code formatting check (Pint)
2. Static analysis (PHPStan)
3. Tests (Pest)

## Development Workflow

1. **Write Code**: Implement your feature or bug fix
2. **Write Tests**: Add tests for your changes
3. **Check Quality**: Run `composer check` to ensure all checks pass
4. **Fix Issues**: Run `composer fix` to auto-fix formatting issues
5. **Commit**: Use clear, descriptive commit messages
6. **Push**: Push your changes to your fork
7. **Pull Request**: Create a pull request with a clear description

## Commit Message Guidelines

- Use the present tense ("Add feature" not "Added feature")
- Use the imperative mood ("Move cursor to..." not "Moves cursor to...")
- Limit the first line to 72 characters or less
- Reference issues and pull requests liberally after the first line

Examples:
```
Add support for custom validation rules

- Implement CustomRule interface
- Add tests for custom rules
- Update documentation

Fixes #123
```

## Pull Request Process

1. Ensure all quality checks pass (`composer check`)
2. Update the README.md or documentation if needed
3. Update the CHANGELOG.md with your changes
4. Ensure your code follows the coding standards
5. Write clear, descriptive PR descriptions
6. Link related issues in the PR description

## Type Safety

This project emphasizes type safety:

- Always use type hints for parameters and return types
- Use PHPDoc blocks for complex types and generics
- Avoid using `mixed` type unless absolutely necessary
- Use strict types declaration in all PHP files

## Questions?

If you have questions about contributing, feel free to open an issue for discussion.

## License

By contributing, you agree that your contributions will be licensed under the MIT License.
