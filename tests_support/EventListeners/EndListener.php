<?php

namespace Test\Lucinda\ConsoleSTDOUT\Support\EventListeners;

use Lucinda\MVC\EventListener\UnFaceted;

/**
 * Records the end-stage callback used by console lifecycle tests
 */
class EndListener implements UnFaceted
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
            "end\n",
            FILE_APPEND
        );
    }
}
