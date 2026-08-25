Copy `.env.local.example` to `.env.local` and fill credentials.

For Search Console, copy `google-search-console.example.json` to `google-search-console.json` and replace placeholders with the Google Cloud service-account key. Add that service account email as a user on the Search Console property.

Never commit `.env.local`, `.env.baminu`, `google-search-console.json`, or backup env files.
