<?php

namespace Test\Lucinda\ConsoleSTDOUT\Support\Controllers;

use Lucinda\ConsoleSTDOUT\Request;
use Lucinda\MVC\Controller\ViewAware;
use Lucinda\MVC\Response\View;

/**
 * Exposes controlled console parameters in the dispatch-test response
 */
class TestController implements ViewAware
{
    /**
     * Initializes the test controller fixture and its retained inputs
     *
     * @param Request $request Current request supplying input values and caller
     * context
     */
    public function __construct(
        /**
         * Current request supplying input values and caller context
         */
        private Request $request
    ) {
    }

    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return View Resolved run produced by this test controller
     */
    public function run(): View
    {
        return new View([
            "argument" => (string) $this->request->parameters(0)
        ]);
    }
}
