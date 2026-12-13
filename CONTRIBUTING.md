# Contributing to Laragon Dashboard

We love your input! We want to make contributing to Laragon Dashboard as easy and transparent as possible, whether it's:

- Reporting a bug
- Discussing the current state of the code
- Submitting a fix
- Proposing new features
- Becoming a maintainer

## Development Setup

1. **Fork the repository**
2. **Create a feature branch**: `git checkout -b feature/amazing-feature`
3. **Make your changes**
4. **Add tests if applicable**
5. **Submit a pull request**

## Code Standards

- Follow **PSR-12** coding standards.
- Add comprehensive comments.
- Include error handling.
- Test on multiple PHP versions.
- **No inline JavaScript** in PHP files (all JS in separate files).
- Use **template partials** for layout consistency.

## Bringing changes over from Nucleus

[Nucleus](https://github.com/LebToki/Nucleus) is the starting point for shared dashboard fixes. Port individual changes and record the Nucleus commit in the Laragon Dashboard commit message. For a platform-neutral file such as `includes/project-visibility.php`, check that the file matches across repositories after the port.

Keep Laragon's Windows service control, installer and PowerShell tooling in this repository. Run PHP lint and exercise the affected dashboard action before pushing. Windows-specific changes also need a Laragon smoke test on Windows. Open the public pull request with any checks still pending listed in the description.

## Report Bugs Using GitHub Issues

We use GitHub issues to track public bugs. Report a bug by [opening a new issue](https://github.com/LebToki/Laragon-Dashboard/issues); it's that easy!

## License

By contributing, you agree that your contributions will be licensed under its MIT License.
