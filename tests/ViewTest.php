<?php

use App\Core\View;
use PHPUnit\Framework\TestCase;

class ViewTest extends TestCase
{
    public function testRendersAViewWithData(): void
    {
        ob_start();
        View::render('profile', ['name' => 'Iqbolshoh Ilhomjonov', 'role' => 'Developer']);
        $output = ob_get_clean();

        $this->assertStringContainsString('Iqbolshoh Ilhomjonov', $output);
    }

    public function testDataIsEscaped(): void
    {
        ob_start();
        View::render('profile', ['name' => '<script>x</script>', 'role' => '']);
        $output = ob_get_clean();

        $this->assertStringNotContainsString('<script>', $output);
        $this->assertStringContainsString('&lt;script&gt;', $output);
    }

    public function testPathTraversalIsRejected(): void
    {
        $this->assertFalse(View::exists('../Core/Router'));
        $this->assertFalse(View::exists('errors/../home'));
        $this->assertTrue(View::exists('errors/404'));

        ob_start();
        View::render('../../public/index');
        $output = ob_get_clean();

        $this->assertSame('View not found: ../../public/index', $output);
    }
}
