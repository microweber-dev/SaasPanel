# SaasPanel



## Run module migrations

```sh
php artisan module:migrate SaasPanel
```



## Publish module assets

```sh
php artisan module:publish SaasPanel
```




### Use module assets in your .blade.php file

Using vite assets
```blade
{{ module_vite('modules/saaspanel/dist', 'resources/assets/js/app.js') }}
{{ module_vite('modules/saaspanel/dist', 'resources/assets/sass/app.scss') }}
```


Using static assets
```blade
{{ asset('modules/saaspanel/img/icon.svg') }}
 ```

### module config values
```php
config('modules.saaspanel.name')
```



### Module views

Extend master layout

```php
@extends('modules.saaspanel::layouts.master')
```

Use Module view

```php
view('modules.saaspanel::example')
```
