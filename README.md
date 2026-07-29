# VMU Backend

Laravel backend project using a simple module structure under `app/Modules`.

## Module Structure

Each module lives in:

```text
app/Modules/{ModuleName}
```

Default module folders:

```text
Controllers/
Database/
  Migrations/
  Seeds/
DTOs/
Interfaces/
Middlewares/
Models/
Repositories/
Requests/
Routes/
Services/
```

Module namespace format:

```php
App\Modules\{ModuleName}\{Segment}
```

Example:

```php
App\Modules\Organization\Controllers\OrganizationController
App\Modules\Organization\Services\OrganizationService
App\Modules\Organization\Repositories\OrganizationRepository
```

Module config is stored in:

```text
config/modules.php
```

Module aliases can be configured in one place:

```php
'aliases' => [
    'org' => 'Organization',
],
```

Then module commands can use the short alias:

```bash
php artisan module:migration create_users_table org
```

## Module Commands

List all module commands:

```bash
php artisan list module
```

Create a new module:

```bash
php artisan make:module Organization
```

Alias:

```bash
php artisan module:make Organization
```

This creates:

```text
app/Modules/Organization
```

with the default module folders and:

```text
app/Modules/Organization/Routes/index.php
```

## Controller

Create a controller inside a module:

```bash
php artisan module:controller Organization Organization
```

Output:

```text
app/Modules/Organization/Controllers/OrganizationController.php
```

If the name does not end with `Controller`, the command appends it automatically.

Overwrite an existing controller:

```bash
php artisan module:controller Organization Organization --force
```

## DTO

Create a DTO inside a module:

```bash
php artisan module:dto OrganizationData Organization
```

Output:

```text
app/Modules/Organization/DTOs/OrganizationData.php
```

Overwrite an existing DTO:

```bash
php artisan module:dto OrganizationData Organization --force
```

## Repository

Create a repository and its interface:

```bash
php artisan module:repo Organization Organization
```

Alias:

```bash
php artisan module:repository Organization Organization
```

Output:

```text
app/Modules/Organization/Repositories/OrganizationRepository.php
app/Modules/Organization/Interfaces/OrganizationRepositoryInterface.php
```

If the name ends with `Repo`, it is normalized to `Repository`.

Examples:

```bash
php artisan module:repo Organization Organization
php artisan module:repo OrganizationRepo Organization
php artisan module:repo OrganizationRepository Organization
```

All produce `OrganizationRepository`.

Overwrite existing repository files:

```bash
php artisan module:repo Organization Organization --force
```

## Service

Create a service and its interface:

```bash
php artisan module:service Organization Organization
```

Output:

```text
app/Modules/Organization/Services/OrganizationService.php
app/Modules/Organization/Interfaces/OrganizationServiceInterface.php
```

If the name does not end with `Service`, the command appends it automatically.

Overwrite existing service files:

```bash
php artisan module:service Organization Organization --force
```

## Migration

Create a migration inside a module:

```bash
php artisan module:migration create_departments_table Organization
php artisan module:migration create_departments_table org
```

Output:

```text
app/Modules/Organization/Database/Migrations/YYYY_MM_DD_HHMMSS_create_departments_table.php
```

For create-table migrations, the command uses `Schema::create`:

```bash
php artisan module:migration create_departments_table Organization
php artisan module:migration create_departments_table Organization --create=departments
```

For update-table migrations, the command uses `Schema::table`:

```bash
php artisan module:migration add_code_to_departments_table Organization
php artisan module:migration add_code_to_departments_table Organization --table=departments
php artisan module:migration add_code_to_departments Organization --table=departments
```

If the command cannot detect the table name from the migration name, pass `--create=table_name` or `--table=table_name`.

Overwrite an existing migration file:

```bash
php artisan module:migration create_departments_table Organization --force
```

## Running Migrations

Module migrations are loaded in:

```text
app/Providers/AppServiceProvider.php
```

The project scans:

```text
app/Modules/*/Database/Migrations
```

Run migrations normally:

```bash
php artisan migrate
```

Rollback normally:

```bash
php artisan migrate:rollback
```

## Module Routes

Module route files are created at:

```text
app/Modules/{ModuleName}/Routes/index.php
```

Routes are not loaded automatically by Laravel just because the file exists. They must be registered in a service provider or route bootstrap.

Recommended provider registration for API module routes:

```php
use Illuminate\Support\Facades\Route;

foreach (glob(app_path('Modules/*/Routes/index.php')) as $path) {
    Route::middleware('api')
        ->prefix('api')
        ->group($path);
}
```

With this setup, a module route file like:

```php
Route::prefix('organization')->group(function () {
    //
});
```

will be served under:

```text
/api/organization
```

## Stubs

Generator stubs live in:

```text
app/Console/Stubs
```

Current stubs:

```text
controller.stub
dto.stub
migration.create.stub
migration.update.stub
repository-interface.stub
repository.stub
routes/index.stub
service-interface.stub
service.stub
```

Update these files if the generated module code needs to change.

## Naming Rules

Module names are normalized to StudlyCase.

Examples:

```text
organization -> Organization
student-profile -> StudentProfile
student_profile -> StudentProfile
```

Class names are normalized to StudlyCase and receive the expected suffix when needed:

```text
organization -> OrganizationController
organization -> OrganizationService
organization -> OrganizationRepository
```

Migration names are normalized to snake_case:

```text
CreateDepartmentsTable -> create_departments_table
create-departments-table -> create_departments_table
```
