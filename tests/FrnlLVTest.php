<?php

declare(strict_types=1);

namespace FrnlLV\Tests;

use FrnlLV\FrnlFacade;
use PHPUnit\Framework\TestCase;

final class FrnlLVTest extends TestCase
{
    public function testFrnlParity(): void
    {
        $facade = new FrnlFacade();
        $this->assertTrue($facade->validateAccessibility('button', 'Save'));
        $facade->registerComponent('SaveBtn');
        $this->assertTrue($facade->hasComponent('SaveBtn'));

        $facade->registerRoute('/home/', 'HomeView');
        $this->assertSame('HomeView', $facade->navigate('/home'));

        $this->assertTrue($facade->setTheme('dark'));
        $this->assertSame('#111111', $facade->themeToken('bg'));

        $seen = [];
        $facade->subscribe(function (array $state) use (&$seen): void {
            $seen[] = $state['count'] ?? null;
        });
        $facade->setState('count', 1);
        $this->assertSame([1], $seen);

        $facade->mount('SaveBtn');
        $this->assertContains('SaveBtn', $facade->mounted());
        $this->assertSame(['email'], $facade->validateField('bad', ['required' => true, 'email' => true]));
        $this->assertSame([], $facade->validateField('a@b.com', ['required' => true, 'email' => true]));
    }
}
