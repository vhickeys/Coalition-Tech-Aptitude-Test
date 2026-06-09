## Installation

The project includes the vendor directory for convenience.

1. Extract the project zip file.

2. Create a MySQL database.

3. You can leave the '.env' file as it is, in the event of a missing '.env' file, just copy '.env.example' to '.env'.

4. Update the database credentials in '.env'.

5. In the event of a missing application key, generate the application key with this command:

> php artisan key:generate

6. Run database migrations with this command below:

> php artisan migrate

For convenience sake, I have exported the database and placed it in the 'database/' folder directory so you can easily import it and use.

7. Start the application:

> php artisan serve

Visit:

http://127.0.0.1:8000


### Optional

If dependencies need to be refreshed, delete the composer.lock file and run the command below:

> composer install

