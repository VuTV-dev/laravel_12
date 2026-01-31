# Generators & Commands

This repository includes interactive generators to standardize module code structure.

## Create a module

- `php artisan m:module Admin`

This creates `Modules/Admin/*` and prefixed base classes for the module.

Useful options:

- `--api` create API-only module (default behavior in this repo unless `--with-web`)
- `--with-web` keep `Routes/web.php`

## Create a controller (interactive wizard)

- `php artisan m:controller Admin Robot`

The wizard can generate (and/or overwrite) optional classes:

- `<Name>CreateRequest`
- `<Name>SearchRequest`
- `<Name>Action`
- `<Name>Query`
- `<Name>Resource`

Then it always generates `<Name>Controller`.

### Enable select-items API during generation

At the end of the wizard, you will be asked:

- `Enable select-items API for this controller?`

If you choose **yes**, the wizard runs `add:select-item` automatically.

## Add select-items API to an existing CRUD

Sometimes CRUD is implemented first, and select-items is added later. Use:

- `php artisan add:select-item Admin Task`

What it does (best-effort, idempotent):

- Creates:
  - `Modules/<Module>/Http/Requests/<Name>SelectItemRequest.php`
  - `Modules/<Module>/Http/Resources/<Name>SelectItemResource.php`
- Patches:
  - `Modules/<Module>/Http/Queries/<Name>Query.php` to use `SelectItemQueryTrait`
  - `Modules/<Module>/Http/Controllers/<Name>Controller.php` to use `SelectItemControllerTrait` + wrapper method
  - `Modules/<Module>/Routes/api.php` to add a `select-items` endpoint (creates a minimal group if needed)

Options:

- `--force` overwrite the generated request/resource files.

### After running add:select-item

If the generator cannot confidently guess the model class, it will create the request with an empty model and print a warning.

Fix by editing:

- `Modules/<Module>/Http/Requests/<Name>SelectItemRequest.php`

and set:

- `protected string $model = App\Models\<Name>::class;`

## Example: FE request/response

Endpoint convention (example for robots):

- `POST /admin/robots/select-items`

Body example:

```json
{
  "filter": { "name": "abc" },
  "key": "id",
  "name": ["name"],
  "info": ["type", "status", "company.name"]
}
```

Response item shape:

```json
{
  "key": 123,
  "name": "Robot A",
  "info": {
    "type": "x",
    "status": 1,
    "company": { "name": "ACME" }
  }
}
```

## Auth API scaffold

- `php artisan m:auth-api {Module} {Model}`

Example:

- `php artisan m:auth-api Admin User`

