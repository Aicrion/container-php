# API Reference

This directory hosts generated API reference documentation.

Generate it locally with [phpDocumentor](https://phpdoc.org):

```bash
phpDocumentor -d src -t docs/api
```

The GitHub Actions workflow `.github/workflows/docs.yml` regenerates this automatically and deploys it to GitHub Pages on every push to `main`.
