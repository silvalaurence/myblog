<p align="center">
  <img src="public/myblog-logo.svg" width="84" height="84" alt="myblog logo">
</p>

<h1 align="center">myblog</h1>

<p align="center"><strong>A community blog for YouTubers, streamers, and gamers.</strong></p>

Finished a game worth recommending? Found a better way to edit gameplay clips? Put it in a post. myblog is a place to share what you’re playing and making, ask for ideas, and see what other people are working on.

## Around the blog

| Where | What you can do |
| --- | --- |
| **Feed** | Catch up on recent posts and write one from the dashboard. |
| **Posts** | Open a post in a popup and edit or delete your own entries. |
| **Profile** | Update your name, email, and password. |

## The MacBook on the home page

Click a post inside the MacBook preview. You can read it and go back to the mini feed without leaving the landing page. The big **HELLO WORLD** stamp still has a job, too. Click the headline and see where it lands.

## Getting it running

You’ll need PHP 8.5, Composer, and Node.js 24. This quick start uses SQLite and can be run from Git Bash or another Bash shell.

```bash
git clone https://github.com/silvalaurence/myblog.git
cd myblog
composer install
cp .env.example .env
php artisan key:generate
php -r "is_file('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
npm ci --ignore-scripts
npm run build
php artisan serve
```

Open [localhost:8000](http://localhost:8000/) and create an account. If you’re using Laragon’s MySQL, create a `myblog` database and set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` before running the migrations.

## Under the hood

Laravel handles accounts, posts, and the database. Blade, React, and Alpine power the pages, with Tailwind CSS for styling and Vite for the frontend build.
