<?php

namespace Test\Lucinda\ConsoleSTDOUT\Support\Resolvers;

use Lucinda\MVC\Response\View;
use Lucinda\MVC\Response\ViewResolver;

/**
 * Produces controlled text output for console resolver assertions
 */
class TextResolver implements ViewResolver
{
    /**
     * Resolves the selected input into its output representation
     *
     * @param View $view View data and optional template selected for rendering
     * @return string Resolved resolve produced by this text resolver
     */
    public function resolve(View $view): string
    {
        $data = $view->getData();
        $contents = (string) file_get_contents($view->getFile());
        foreach ($data as $key => $value) {
            $contents = str_replace(
                "{{" . $key . "}}",
                (string) $value,
                $contents
            );
        }
        return $contents;
    }
}
