<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\View;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class ViewTest extends TestCase
{
    /** @var string */
    private $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'view_test_' . bin2hex(random_bytes(4));
        mkdir($this->dir . '/sub', 0777, true);
        mkdir($this->dir . '/_ui', 0777, true);

        file_put_contents($this->dir . '/base.php', '<html><title><?= $this->section(\'title\', \'Default\') ?></title><body><?= $this->section(\'content\') ?></body></html>');
        file_put_contents(
            $this->dir . '/page.php',
            '<?php $this->layout(\'base\', [\'extra\' => 1]); $this->start(\'title\'); ?>T-<?= $e($name) ?><?php $this->stop(); ?>'
            . '<p><?= $e($name) ?> <?= $e($base_url) ?> <?= $this->ui(\'chip\', [\'label\' => \'<b>x</b>\']) ?></p>'
        );
        file_put_contents($this->dir . '/_ui/chip.php', '<i><?= $e($label) ?></i>');
        file_put_contents($this->dir . '/nolayout.php', 'plain <?= $e($v ?? \'none\') ?>');
        file_put_contents($this->dir . '/boom.php', 'before<?php throw new \\LogicException(\'boom\'); ?>');
        file_put_contents($this->dir . '/sub/x.php', 'x');
    }

    protected function tearDown(): void
    {
        foreach (['/sub/x.php', '/_ui/chip.php', '/base.php', '/page.php', '/nolayout.php', '/boom.php'] as $f) {
            @unlink($this->dir . $f);
        }
        @rmdir($this->dir . '/sub');
        @rmdir($this->dir . '/_ui');
        @rmdir($this->dir);
    }

    public function testLayoutSectionsGlobalsPartialAndEscaping(): void
    {
        $view = new View($this->dir, ['base_url' => '/app/']);
        $html = $view->render('page', ['name' => '<script>"x"</script>']);

        $this->assertStringContainsString('<title>T-&lt;script&gt;&quot;x&quot;&lt;/script&gt;</title>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('/app/', $html);
        $this->assertStringContainsString('<i>&lt;b&gt;x&lt;/b&gt;</i>', $html);
        $this->assertStringStartsWith('<html>', $html);
    }

    public function testRenderWithoutLayoutAndExtensionIsOptional(): void
    {
        $view = new View($this->dir);
        $this->assertSame('plain none', $view->render('nolayout.php'));
        $this->assertSame('plain 5', $view->render('nolayout', ['v' => 5]));
    }

    public function testEscapeHandlesNullBoolAndArrays(): void
    {
        $view = new View($this->dir);
        $this->assertSame('', $view->e(null));
        $this->assertSame('', $view->e(false));
        $this->assertSame('1', $view->e(true));
        $this->assertSame('', $view->e(['a']));
        $this->assertSame('42', $view->e(42));
        $this->assertSame('&#039;', $view->e("'"));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidNames(): array
    {
        return [
            'traversal' => ['../secret'],
            'absolute' => ['/etc/passwd'],
            'dots' => ['sub/../page'],
            'empty' => [''],
            'backslash' => ['sub\\x'],
        ];
    }

    /**
     * @dataProvider invalidNames
     */
    public function testInvalidNamesAreRejected(string $name): void
    {
        $view = new View($this->dir);
        $this->expectException(InvalidArgumentException::class);
        $view->render($name);
    }

    public function testMissingTemplateThrows(): void
    {
        $view = new View($this->dir);
        $this->expectException(RuntimeException::class);
        $view->render('does-not-exist');
    }

    public function testExceptionInTemplateDoesNotLeakOutputBuffers(): void
    {
        $view = new View($this->dir);
        $level = ob_get_level();
        try {
            $view->render('boom');
            $this->fail('Expected exception');
        } catch (\LogicException $e) {
            $this->assertSame($level, ob_get_level());
        }
    }

    public function testInvalidViewsPathThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new View($this->dir . '/nope');
    }
}
