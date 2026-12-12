<?php

namespace Test\Lucinda\ConsoleSTDOUT\Support\EventListeners;

use Lucinda\MVC\EventListener\UnFaceted;

/**
 * Records the request-stage callback used by console lifecycle tests
 */
class RequestListener implements UnFaceted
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
            "request\n",
            FILE_APPEND
        );
    }
}
