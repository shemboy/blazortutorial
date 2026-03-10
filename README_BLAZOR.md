# Blazor Tutorial Web App

This is a comprehensive Blazor tutorial web application built with Laravel.

## Features
- **Tutorial Sections:** Learn Blazor from beginners guides.
- **200 Quizzes:** Test your knowledge with 200 unique quizzes.
- **w3schools Design:** Clean and easy-to-understand UI.
- **Responsive Layout:** Works on mobile and desktop.

## How to Run
1. Ensure you have PHP and Composer installed.
2. Clone this repository (or use the current directory).
3. Run `composer install` (if not already done).
4. Start the server:
   ```bash
   php artisan serve
   ```
5. Open `http://localhost:8000` in your browser.

## Data Source
The tutorial content and quizzes are stored in `storage/app/data/`.
- `chapters.json`: Tutorial chapters.
- `quizzes.json`: 200 quizzes.

## Database (Optional)
Migrations and Models are included for `Chapter` and `Quiz` if you wish to use a real database in the future.
To use a real database:
1. Configure `.env`.
2. Run `php artisan migrate --seed`.
