# Iterate large text inputs without buffering all rows

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer.
2. Copy `LineStream.php` to `app/Services/LineStream.php`. Change its namespace to `App\Services` and import `App\Services\LineStream` wherever you use it.
3. Inject LineStream into your Artisan import command or queued import job.
4. Use a trusted path from Laravel's local filesystem and process each line or a bounded chunk. Paths should come from your importer, never from a raw request parameter.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   foreach (app(LineStream::class)->lines(storage_path('app/import.txt'))->take(10) as $line) {
       logger()->debug('Import line read.', ['length' => strlen($line)]);
   }
   ~~~

6. Place a multiline test file under `storage/app` and verify early iteration and blank lines work. Copy `LineStreamTest.php` to `tests/Unit/LineStreamTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=LineStreamTest`.

[Laravel documentation](https://laravel.com/docs/13.x/collections)
