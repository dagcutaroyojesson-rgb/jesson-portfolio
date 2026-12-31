# Jesson Portfolio

## IT 110 Final Project

### Project Description

A personal portfolio website developed using Laravel,
Vue.js, and Inertia.js with an admin dashboard for
managing portfolio projects.

### System Features

- Personal Portfolio Website
- Owner Authentication
- Admin Dashboard
- Create, Read, Update, and Delete Projects (CRUD)
- Database Integration
- Form Validation

### Technologies Used

- Laravel
- Vue.js
- Inertia.js
- TypeScript
- Tailwind CSS
- SQLite
- PHP
- Git and GitHub

### Installation and Setup

1. Clone the repository.

```bash
git clone https://github.com/dagcutaroyojesson-rgb/jesson-portfolio.git
cd jesson-portfolio
```

2. Install dependencies.

```bash
composer install
npm install
```

3. Configure the environment.

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure SQLite and create the database.

Create an empty database/database.sqlite file.
Set DB_CONNECTION=sqlite in the .env file.

5. Run database migrations.

```bash
php artisan migrate
```

6. Start the Laravel server.

```bash
php artisan serve
```

7. Open another terminal and run:

```bash
npm run dev
```

8. Open the website in your browser.

http://127.0.0.1:8000

### Developer

Jesson Dagcuta

### Subject

IT 110 - Final Project
