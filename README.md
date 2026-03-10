## https://github.com/peterpetrus/passport-token/tree/master
# Getting started

## Installation laravel

Install all the dependencies using composer

    composer install

Copy the example env file and make the required configuration changes in the .env file

    cp .env.example .env

Generate a new application key

    php artisan key:generate

Generate a new JWT authentication secret key

    php artisan passport:install

Run the database migrations (**Set the database connection in .env before migrating**)

    php artisan migrate

Start the local development server

    php artisan serve

You can now access the server at http://localhost:8000


To link storage we have to go to admin and upload  image using editor

    php artisan storage:link


You can run Swagger. it following the commands below:


    php artisan l5-swagger:generate


You can now access the server at http://localhost:8000/api/ca-docs

Generate a artisan command

    php artisan make:model ModelName -m

    php artisan migrate

    php artisan migrate:rollback

    php artisan make:repository [NameRepository] -i

    php artisan make:service [serviceName]
