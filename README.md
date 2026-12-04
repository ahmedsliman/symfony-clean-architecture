# Symfony Conference Guestbook

A small conference guestbook built with Symfony 5.4. Visitors leave feedback, comments go
through spam checking and a moderation workflow, and admins review them in EasyAdmin.

The code started as the Symfony Fast Track tutorial. It has since been typed (PHPStan
level 6), covered by functional tests, and wired into CI.

## What it does

- Conference list and detail pages with paginated, published-only comments.
- Comment form with optional photo upload and server-side validation.
- Akismet spam scoring (`App\SpamChecker`).
- Comment lifecycle as a Symfony Workflow state machine: `submitted`, `ham` /
  `potential_spam`, `published` / `rejected` / `spam`.
- Async processing with Messenger; email and Slack notifications for moderators.
- EasyAdmin back office for conferences and comments.
- Read-only API Platform endpoints for conferences and published comments.
- HTTP caching on the conference list.

## Request flow

```
ConferenceController::show
  persist Comment (state: submitted)
  dispatch CommentMessage (async)
    CommentMessageHandler
      SpamChecker
      Workflow transition
      Notifier (email / Slack)
```

## Tests and static analysis

```bash
make tests          # drops/creates the test DB, migrates, loads fixtures, runs PHPUnit
php bin/phpunit     # if the test DB is already prepared
curl -sSL -o phpstan.phar https://github.com/phpstan/phpstan/releases/download/1.12.32/phpstan.phar
php phpstan.phar analyse   # PHPStan level 6, src/ only
```

The tests cover the read path, the comment write path (valid and invalid input), admin
access control, message payloads, and spam-score mapping against mocked HTTP responses.
CI runs the same commands.

## Running it

Requires PHP 8.1, Composer 2.2, and Docker for Postgres.

```bash
docker compose up -d database
composer install
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
yarn install && yarn dev      # frontend assets
symfony serve
```

Defaults live in `.env`; test values live in `.env.test`. The admin fixture user is
`ahmedsoliman` / `admin`.

## Known constraints

- Symfony 5.4 is end-of-life; the next step is an upgrade to 6.4/7.x, not a patch.
- Several controllers still contain step-by-step comments from the tutorial, and there is
  unused code (`HomeController`'s debug branch, `AdminController::purgeHttpCache`).
- Frontend assets must be built before the UI works; functional tests disable Encore
  strict mode so they do not need a Node build.
- The test suite is functional/unit level only. There is no browser end-to-end test.

## License

Proprietary (learning project).
