# clackies-site

The clackies.com website. WordPress on clackies.com checks this project for new versions.

- `clackies-coming-soon/` is the site itself
- `version.json` says which version is newest
- `clackies-coming-soon-<version>.zip` is what WordPress installs

To release: change the version in `clackies-coming-soon.php`, add a zip with that version in its name, then update `version.json`.
