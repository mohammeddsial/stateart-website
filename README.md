# Stateart Pakistan website

The repository root contains the public static preview. English pages use the root paths and their Urdu versions use `/urdu/`. The preview calculator opens the WordPress site to submit a quotation.

- `assets/` contains the shared public styles, scripts, fonts and media.
- `wordpress-theme/` contains the merged Stateart theme from the `wp-theme` branch. Only the WordPress installation runs this code. The static host excludes this directory through `.vercelignore`.
- WordPress administrators can find private quotation contacts under **Briefs → Client list**. Only explicit opt-ins are included in the subscribers export.

Keep the client database, CSV exports and server credentials out of Git and the static preview. Deploy the theme from `wp-theme` and refresh the preview from the public output when changing the live site.
