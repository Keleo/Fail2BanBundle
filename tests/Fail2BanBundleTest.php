<?php

/*
 * This file is part of the "Fail2BanBundle" for Kimai.
 * All rights reserved by Kevin Papst (www.keleo.de).
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KimaiPlugin\Fail2BanBundle\Tests;

use App\Plugin\PluginInterface;
use KimaiPlugin\Fail2BanBundle\Fail2BanBundle;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Fail2BanBundle::class)]
class Fail2BanBundleTest extends TestCase
{
    public function testImplementsPluginInterface(): void
    {
        $bundle = new Fail2BanBundle();

        self::assertInstanceOf(PluginInterface::class, $bundle);
    }
}
