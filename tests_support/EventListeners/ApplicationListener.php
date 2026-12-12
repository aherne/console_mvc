<?php

namespace Test\Lucinda\ConsoleSTDOUT\Support\EventListeners;

use Lucinda\MVC\EventListener\UnFaceted;

/**
 * Records the application-stage callback used by console lifecycle tests
 */
class ApplicationListener implements UnFaceted
{
    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return void
     */
    public function run(): void
    {
        file_put_contents(
            (string) getenv("FC_EVENT_LOG"),
            "application\n",
            FILE_APPEND
        );
    }
}
