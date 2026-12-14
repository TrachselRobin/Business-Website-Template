# CMS

Run `composer install`, `php bin/console doctrine:migrations:migrate`, `symfony server:start`. Open `/` and `/admin/pages`. Existing accounts are preserved.

Register pages and layout instances in `ContentDefinitionRegistry`. Define each field type and default there (not in the database). Include the corresponding Twig field with `field_key`; pass `page_key` and a stable `component_key` to each layout instance. Do not rename keys without migrating content.

Changes save on change/blur. Images accept JPEG, PNG, WebP up to 10 MB and 40 megapixels. Alt+Backspace on a focused field resets it; images can be reset while the file input is focused. Uploaded files remain on disk after replacement/reset; back up uploads and database together. Configure the web server to serve uploads as static files only, never execute them.

Admin and website CSS are isolated using an iframe. The editor uses the same website template. Content is shared across UI locales for now. Page names are currently registry-defined; no rename UI yet. Public route currently only home; add routes for additional pages.

Verification: PHP syntax and JavaScript syntax checks only; Composer, database and browser integration need local verification. Run `php bin/console lint:twig templates`, `php bin/console lint:container`, `php bin/console doctrine:schema:validate` after installation.
