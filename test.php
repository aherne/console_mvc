<?php

$autoloadFolder = __DIR__;
while (!is_file($autoloadFolder . '/vendor/autoload.php')) {
    $parentFolder = dirname($autoloadFolder);
    if ($parentFolder === $autoloadFolder) {
        fwrite(STDERR, "Install test dependencies with Composer first.\n");
        exit(2);
    }
    $autoloadFolder = $parentFolder;
}
require_once $autoloadFolder . '/vendor/autoload.php';

try {
    $environment = getenv("ENVIRONMENT") ?: "local";
    new Lucinda\UnitTest\ConsoleController(
        "tests_config/unit-tests.xml",
        $environment
    );
} catch (Exception $e) {
    var_dump($e);
    echo $e->getMessage();
}
