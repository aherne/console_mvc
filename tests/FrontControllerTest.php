<?php

namespace Test\Lucinda\ConsoleSTDOUT;

use Lucinda\MVC\Exceptions\FacetException;
use Lucinda\ConsoleSTDOUT\Application;
use Lucinda\ConsoleSTDOUT\FrontController;
use Lucinda\MVC\EventScheduler;
use Lucinda\UnitTest\Result;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Strings;

class FrontControllerTest
{
    public function addFacet(): array
    {
        $path = dirname(__DIR__)
            . '/tests_config/fixtures/front-controller.xml';
        $controller = new FrontController($path, new EventScheduler());
        $facet = (new Application($path))->getApplicationInfo();
        $controller->addFacet($facet);
        $injector = (new \ReflectionProperty(
            $controller,
            'reflectionInjector'
        ))->getValue($controller);
        $registry = (new \ReflectionProperty($injector, 'facets'))
            ->getValue($injector);
        $results = [new Result(
            $registry->get($facet::class) === $facet,
            'Constructor injection retains the exact hydrated facet instance.'
        )];
        $duplicateRejected = false;
        try {
            $controller->addFacet(clone $facet);
        } catch (FacetException) {
            $duplicateRejected = true;
        }
        $results[] = new Result(
            $duplicateRejected && $registry->get($facet::class) === $facet,
            'Duplicate types fail while preserving the original facet.'
        );
        return $results;
    }

    public function run(): array
    {
        $logFile = sys_get_temp_dir()
            . "/console-stdout-front-controller-" . uniqid(
                "",
                true
            ) . ".log";
        @unlink($logFile);

        $command = sprintf(
            "FC_EVENT_LOG=%s php %s %s %s %s",
            escapeshellarg($logFile),
            escapeshellarg(
                dirname(__DIR__) . '/tests_support/front_controller_tester.php'
            ),
            escapeshellarg(
                dirname(__DIR__) . '/tests_config/fixtures/front-controller.xml'
            ),
            escapeshellarg("test"),
            escapeshellarg("world")
        );
        $output = trim((string) shell_exec($command));
        $events = file_exists(
            $logFile
        ) ? file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
        @unlink($logFile);

        return [
            (new Strings($output))->assertEquals("Test: world"),
            (new Arrays(
                $events
            ))->assertEquals(["start", "application", "request", "end"])
        ];
    }
}
