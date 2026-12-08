<?php

declare(strict_types=1);

namespace App\Utils;

use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * Minimal native-PHP view renderer (layouts, sections, partials, escaping).
 *
 * Inside a template, `$this` is this View and `$e($value)` escapes for HTML.
 *
 *   <?php $this->layout('layouts/app', ['active' => 'livres']); ?>
 *   <?php $this->start('crumbs'); ?>Accueil / Livres<?php $this->stop(); ?>
 *   <h1><?= $e($title) ?></h1>
 *
 * The output of a template becomes the `content` section of its layout.
 */
final class View
{
    /** @var string */
    private $path;

    /** @var array<string, mixed> */
    private $globals;

    /** @var array<string, string> */
    private $sections = [];

    /** @var list<string> */
    private $openSections = [];

    /** @var array{0: string, 1: array<string, mixed>}|null */
    private $layout = null;

    /**
     * @param array<string, mixed> $globals Variables available in every template (base_url, csp_nonce, …)
     */
    public function __construct(string $path, array $globals = [])
    {
        $real = realpath($path);
        if ($real === false || !is_dir($real)) {
            throw new InvalidArgumentException('Views path does not exist: ' . $path);
        }
        $this->path = $real;
        $this->globals = $globals;
    }

    /**
     * Render a template (name without extension, e.g. "livres/index") and return the HTML.
     *
     * @param array<string, mixed> $data
     */
    public function render(string $template, array $data = []): string
    {
        $this->sections = [];
        $this->openSections = [];
        $this->layout = null;

        return $this->renderTemplate($template, array_merge($this->globals, $data));
    }

    /**
     * Render a partial and return its HTML (no layout handling for the caller).
     *
     * @param array<string, mixed> $data
     */
    public function partial(string $template, array $data = []): string
    {
        return $this->renderTemplate($template, array_merge($this->globals, $data));
    }

    /**
     * Shortcut for reusable UI components stored in `_ui/` (alert, badge, field, pager, …).
     *
     * @param array<string, mixed> $data
     */
    public function ui(string $component, array $data = []): string
    {
        return $this->partial('_ui/' . $component, $data);
    }

    /**
     * Declare the layout wrapping the current template.
     *
     * @param array<string, mixed> $data Extra variables for the layout
     */
    public function layout(string $template, array $data = []): void
    {
        $this->layout = [$template, $data];
    }

    public function start(string $name): void
    {
        $this->openSections[] = $name;
        ob_start();
    }

    public function stop(): void
    {
        $name = array_pop($this->openSections);
        if ($name === null) {
            throw new RuntimeException('View::stop() called without a matching start().');
        }
        $this->sections[$name] = (string) ob_get_clean();
    }

    /** Raw HTML of a section (or $default when the page did not define it). */
    public function section(string $name, string $default = ''): string
    {
        return $this->sections[$name] ?? $default;
    }

    /**
     * Escape a value for HTML text and attributes.
     *
     * @param mixed $value
     */
    public function e($value): string
    {
        if ($value === null || $value === false) {
            return '';
        }
        if (!is_scalar($value) && !(is_object($value) && method_exists($value, '__toString'))) {
            return '';
        }

        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * @param array<string, mixed> $data
     */
    private function renderTemplate(string $template, array $data): string
    {
        $outer = $this->layout;
        $this->layout = null;
        $content = $this->capture($template, $data);
        $layout = $this->pendingLayout();
        $this->layout = $outer;

        if ($layout !== null) {
            $this->sections['content'] = $content;
            $content = $this->renderTemplate($layout[0], array_merge($data, $layout[1]));
        }

        return $content;
    }

    /**
     * Layout requested by the template that was just rendered (set via layout()).
     *
     * @return array{0: string, 1: array<string, mixed>}|null
     */
    private function pendingLayout(): ?array
    {
        return $this->layout;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function capture(string $template, array $data): string
    {
        $file = $this->resolve($template);
        $level = ob_get_level();

        $run = function (string $viewFile, array $viewData): void {
            $e = function ($value): string {
                return $this->e($value);
            };
            extract($viewData, EXTR_SKIP);
            include $viewFile;
        };

        ob_start();
        try {
            $run($file, $data);
        } catch (Throwable $t) {
            while (ob_get_level() > $level) {
                ob_end_clean();
            }
            throw $t;
        }

        return (string) ob_get_clean();
    }

    private function resolve(string $template): string
    {
        if (substr($template, -4) === '.php') {
            $template = substr($template, 0, -4);
        }
        if ($template === '' || preg_match('#^[A-Za-z0-9_][A-Za-z0-9_/\-]*$#', $template) !== 1 || strpos($template, '..') !== false) {
            throw new InvalidArgumentException('Invalid view name: ' . $template);
        }

        $file = realpath($this->path . DIRECTORY_SEPARATOR . $template . '.php');
        if ($file === false || strpos($file, $this->path . DIRECTORY_SEPARATOR) !== 0) {
            throw new RuntimeException('View not found: ' . $template);
        }

        return $file;
    }
}
