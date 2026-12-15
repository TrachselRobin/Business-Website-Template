# CMS

Run `composer install`, `php bin/console doctrine:migrations:migrate`, `symfony server:start`. Open `/` and `/admin/pages`. Existing accounts are preserved.

Register pages and layout instances in `ContentDefinitionRegistry`. Define each field type and default there (not in the database). Include the corresponding Twig field with `field_key`; pass `page_key` and a stable `component_key` to each layout instance. Do not rename keys without migrating content.

Changes save on change/blur. Images accept JPEG, PNG, WebP up to 10 MB and 40 megapixels. Alt+Backspace on a focused field resets it; images can be reset while the file input is focused. Uploaded files remain on disk after replacement/reset; back up uploads and database together. Configure the web server to serve uploads as static files only, never execute them.

Admin and website CSS are isolated using an iframe. The editor uses the same website template. Content is shared across UI locales for now. Page names are currently registry-defined; no rename UI yet. Public route currently only home; add routes for additional pages.

## Admin navigation

Overview opens the dashboard. Pages lists the entries from `ContentDefinitionRegistry` and each submenu entry opens its page editor.

Developer accounts also see a read-only user list at `/developer/users` and invitation records at `/developer/invitations`. Active invitations are unused, unexpired and belong to accounts still awaiting activation. Choose Inactive to see used or expired invitations and those whose accounts have already been activated. The filter is stored in the URL as `?status=active` or `?status=inactive`. Only token hashes are stored, so original invitation URLs cannot be recovered from the list.

## Verification

Run `make check`, `php bin/console lint:twig templates`, `php bin/console lint:container` and `php bin/console doctrine:schema:validate` after installation.
