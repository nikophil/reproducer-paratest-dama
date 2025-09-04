<?php

declare(strict_types=1);

/*
 * This file is part of the zenstruck/foundry package.
 *
 * (c) Kevin Bond <kevinbond@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\PHPUnit;

use PHPUnit\Event\Event;
use PHPUnit\Event\TestRunner\Configured;
use PHPUnit\Event\TestRunner\BootstrapFinished;
use PHPUnit\Event\Test\DataProviderMethodCalled;
use PHPUnit\Event\Test\DataProviderMethodFinished;
use PHPUnit\Event\TestSuite\Loaded as TestSuiteLoaded;
use PHPUnit\Event\Application\Started as ApplicationStarted;
use PHPUnit\Event\TestRunner\Started as TestRunnerStarted;
use PHPUnit\Event\TestRunner\BootstrapFinishedSubscriber;
use PHPUnit\Event\Test\DataProviderMethodCalledSubscriber;
use PHPUnit\Event\Test\DataProviderMethodFinishedSubscriber;
use PHPUnit\Event\TestSuite\LoadedSubscriber as TestSuiteLoadedSubscriber;
use PHPUnit\Event\Application\StartedSubscriber as ApplicationStartedSubscriber;
use PHPUnit\Event\TestRunner\StartedSubscriber as TestRunnerStartedSubscriber;
use PHPUnit\Event\TestRunner\ConfiguredSubscriber;
use PHPUnit\Runner;
use PHPUnit\TextUI;

final class PHPUnitExtension implements Runner\Extension\Extension
{
    public function bootstrap(
        TextUI\Configuration\Configuration $configuration,
        Runner\Extension\Facade $facade,
        Runner\Extension\ParameterCollection $parameters,
    ): void {
        $facade->registerSubscribers(
            new class implements ConfiguredSubscriber {
                public function notify(Configured $event): void
                {
                    PHPUnitExtension::printEvent($event);
                }
            },
            new class implements BootstrapFinishedSubscriber {
                public function notify(BootstrapFinished $event): void
                {
                    PHPUnitExtension::printEvent($event);
                }
            },
            new class implements DataProviderMethodCalledSubscriber {
                public function notify(DataProviderMethodCalled $event): void
                {
                    PHPUnitExtension::printEvent($event);
                }
            },
            new class implements DataProviderMethodFinishedSubscriber {
                public function notify(DataProviderMethodFinished $event): void
                {
                    PHPUnitExtension::printEvent($event);
                }
            },
            new class implements TestSuiteLoadedSubscriber {
                public function notify(TestSuiteLoaded $event): void
                {
                    PHPUnitExtension::printEvent($event);
                }
            },
            new class implements ApplicationStartedSubscriber {
                public function notify(ApplicationStarted $event): void
                {
                    PHPUnitExtension::printEvent($event);
                }
            },
            new class implements TestRunnerStartedSubscriber {
                public function notify(TestRunnerStarted $event): void
                {
                    PHPUnitExtension::printEvent($event);
                }
            },
        );
    }

    public static function printEvent(Event $event): void
    {
        $dir = dirname(__DIR__, 2) . '/var/debug';

        if (!is_dir($dir)) {
            mkdir($dir);
        }

        $filename = str_contains($_SERVER['SCRIPT_NAME'], 'paratest')
            ? sprintf('%s/debug_paratest_%s.log', $dir, getenv('TEST_TOKEN') ?: 'bootstrap')
            : "$dir/debug_phpunit.log";

        file_put_contents(
            $filename,
            $event::class . "\n",
            FILE_APPEND
        );
    }
}
