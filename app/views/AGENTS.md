# AGENTS — Views (native PHP templates)

Read root [AGENTS.md](../../AGENTS.md) first. Security: [SECURITY.md](../../SECURITY.md).

## Purpose

HTML (and fragments) only. **Native PHP templates** (`*.php`) under `app/views/`, rendered by `App\Utils\View` (`app/Utils/View.php`). No Twig, Latte or Blade.

## Nuances (easy to get wrong)

1. **Engine:** `App\Utils\View` is created in `services.php`. Controllers call `$app->render('name', $data)`; the name has no extension (`livres/index` → `app/views/livres/index.php`).
2. **Escaping is manual.** PHP does not auto-escape. Always write `<?= $e($value) ?>`. Echo raw only what comes from `$this->ui()`, `$this->partial()` or `$this->section()`. See SECURITY.md.
3. **Variables:** the keys of `$data` become local variables. Globals available everywhere: `$base_url` (trailing slash), `$csp_nonce`, `$app_env`. Give optional variables a default with `??` (`$filters = $filters ?? [];`).
4. **Layouts:** a page declares its layout, then fills sections; its own output becomes the layout's `content` section.

   ```php
   <?php
   $this->layout('layouts/app', ['active' => 'livres']);   // also: layouts/auth, layouts/public
   $this->start('title'); ?>Livres<?php $this->stop();
   $this->start('crumbs'); ?>Accueil / Livres<?php $this->stop();
   ?>
   <h1>Livres</h1>
   ```

   Layouts read sections with `<?= $this->section('crumbs', 'Accueil') ?>`. Sections used today: `title`, `head`, `crumbs`, `modals`, `content`. `layouts/*` themselves use `base.php`; the dev pages (`welcome`, `posts/*`) use `layout.php`.
5. **Layout data:** variables set in the page (e.g. a defaulted `$current_user`) reach the layout only through `$this->layout('layouts/app', ['current_user' => $current_user])`.
6. **Components** live in `_ui/` and are called with `$this->ui('badge', ['text' => 'Libre', 'kind' => 'success'])` (alert, badge, field, pager, filters_actions). They return HTML and escape their own inputs; add a new component as `_ui/<name>.php`.
7. **No business logic:** no DB calls, no `$_ENV`, no `Flight::` in templates. Pass data from the controller.
8. **Links:** `<?= $e($base_url) ?>posts` — `base_url` always ends with `/`.
9. **CSP:** inline `<script>` / `<style>` need `nonce="<?= $e($csp_nonce) ?>"`.
10. **Template names** are validated (letters, digits, `_`, `-`, `/`) and resolved inside `app/views/` only. Never build a name from user input.
11. **Static analysis:** `app/views/*` is excluded from PHPStan (templates use implicit variables). Cover pages with `tests/Unit/ViewTemplatesTest.php` (renders every page, fails on warnings) — add new pages to its data provider.
12. **JSON APIs** do not use views — controllers return `$app->json(...)`.

## Do not

- Add a second template engine.
- `echo $value` without `$e()`.
- Put secrets or env dumps in templates for "debugging" on shared environments.
