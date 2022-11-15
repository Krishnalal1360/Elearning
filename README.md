<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Eazy Electrical Learning

## **Installation Guide**

### -**Requirement**
    1) PHP ^7.4
    2) MySQL 8.0
    3) Composer 1.0 or above
    4) Git

### -**Setup and configuration**
    1) git clone https://github.com/DIGITALAPTECH/elearningbkend.git
    2) composer update
    3) create database in mysql "elearning"
    4) update mysql database connection configuration details in .env file in below section
        DB_DATABASE=
        DB_USERNAME=
        DB_PASSWORD=
    5) php artisan key:generate
    6) php artisan migrate
    7) php artisan db:seed
    8) php artisan config:cache
    9) php artisan route:clear
    10) php artisan passport:install
    11) php artisan server --port=8000