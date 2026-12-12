<?php

namespace Test\Lucinda\ConsoleSTDOUT\Support\EventListeners;

use Lucinda\MVC\EventListener\UnFaceted;

/**
 * Records the start-stage callback used by console lifecycle tests
 */
class StartListener implements UnFaceted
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
            "start\n",
            FILE_APPEND
        );
    }
}
