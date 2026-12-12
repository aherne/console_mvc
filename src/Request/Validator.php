<?php

namespace Lucinda\ConsoleSTDOUT\Request;

use Lucinda\ConsoleSTDOUT\Exceptions\RouteNotFoundException;
use Lucinda\ConsoleSTDOUT\Request;
use Lucinda\MVC\Application;
use Lucinda\MVC\Exceptions\ConfigurationException;
use Lucinda\MVC\Facet;
use Lucinda\MVC\RequestValidator;

/**
 * Validates request data based on Application and Request objects and saves
 * results to Attributes
 */
final class Validator implements Facet, RequestValidator
{
    /**
     * Configured route used to dispatch this request
     */
    private string $route;
    /**
     * Resolver format identifier
     */
    private string $format;

    /**
     * Resolves the requested command route and configured response format
     *
     * @param Application $application Parsed application configuration used to
     * select routes and resolvers
     * @param Request $request Current request supplying input values and caller
     * context
     */
    public function __construct(Application $application, Request $request)
    {
        $this->setRoute($application, $request);
        $this->setFormat($application);
    }

    /**
     * Sets valid route requested by user
     *
     * @throws RouteNotFoundException If the requested command route is not
     * configured
     * @return string Resolved set route produced by this validator
     * @param Application $application Parsed application configuration used to
     * select routes and resolvers
     * @param Request $request Current request supplying input values and caller
     * context
     */
    private function setRoute(Application $application, Request $request): void
    {
        $route = $request->getRoute();
        if ($route == "") {
            $route = $application->getApplicationInfo()->getDefaultRoute();
        }
        if ($application->getRoutes($route) === null) {
            throw new RouteNotFoundException(
                "Route could not be matched to routes.route tag @ " .
                    "XML: " . $route
            );
        }
        $this->route = $route;
    }

    /**
     * Gets validated route
     *
     * @return string Configured route used to dispatch this request
     */
    public function getRoute(): string
    {
        return $this->route;
    }

    /**
     * Sets valid format to use in response for current request
     *
     * @throws ConfigurationException If required settings or dependencies are
     * missing or invalid
     * @param Application $application Parsed application configuration used to
     * select routes and resolvers
     */
    private function setFormat(Application $application): void
    {
        $extension = $application->getApplicationInfo()->getDefaultFormat();
        $route = $application->getRoutes($this->route);
        if ($route->getFormat()) {
            $extension = $route->getFormat();
        }
        if ($application->getResolvers($extension) === null) {
            throw new ConfigurationException(
                "Format could not be matched to resolvers.resolver " .
                    "tag @ XML: " . $extension
            );
        }
        $this->format = $extension;
    }

    /**
     * Gets validated format
     *
     * @return string Resolver format identifier
     */
    public function getFormat(): string
    {
        return $this->format;
    }
}
