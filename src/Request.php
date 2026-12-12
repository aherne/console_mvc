<?php

namespace Lucinda\ConsoleSTDOUT;

use Lucinda\MVC\Exceptions\ConfigurationException;
use Lucinda\ConsoleSTDOUT\Request\UserInfo;
use Lucinda\MVC\Facet;

/**
 * Detects information about request from $_SERVER (mainly). Once detected,
 * parameters are immutable.
 */
class Request implements Facet
{
    /**
     * Configured route used to dispatch this request
     */
    private string $route;
    /**
     * Command-line parameters after removal of the script and route arguments
     *
     * @var string[]
     */
    private array $parameters = array();
    /**
     * Operating-system family used to interpret request metadata
     */
    private string $operatingSystem;
    /**
     * Account and authentication-stage information loaded by persistence
     */
    private UserInfo $userInfo;

    /**
     * Detects all aspects of a request.
     *
     * @throws ConfigurationException If required settings or dependencies are
     * missing or invalid
     */
    public function __construct()
    {
        $server = $_SERVER;
        if (!isset($server["argv"])) {
            throw new ConfigurationException(
                "API requires being called from console!"
            );
        }

        $this->setRoute($server);
        $this->setParameters($server);
        $this->setOperatingSystem();
        $this->setUserInfo($server);
    }

    /**
     * Sets route requested from console
     *
     * @param array<string, mixed> $server Server metadata or configuration
     * supplied to this operation
     */
    private function setRoute(array $server): void
    {
        $this->route = ($server["argv"][1] ?? "");
    }

    /**
     * Gets route requested from console
     *
     * @return string Configured route used to dispatch this request
     */
    public function getRoute(): string
    {
        return $this->route;
    }

    /**
     * Sets parameters sent by client from console
     *
     * @param array<string, mixed> $server Server metadata or configuration
     * supplied to this operation
     */
    private function setParameters(array $server): void
    {
        foreach ($server["argv"] as $i => $value) {
            if ($i > 1) {
                $this->parameters[] = $value;
            }
        }
    }

    /**
     * Gets request parameters detected by optional position
     *
     * @param integer $index Zero-based position in the remaining command-line
     * parameters
     * @return string[]|string | null Command-line parameters after removal of
     * the script and route arguments
     */
    public function parameters(int $index = -1)
    {
        if ($index == -1) {
            return $this->parameters;
        } else {
            return ($this->parameters[$index] ?? null);
        }
    }

    /**
     * Sets operating system API is running into
     */
    private function setOperatingSystem(): void
    {
        $this->operatingSystem = php_uname("s");
    }

    /**
     * Gets operating system name API is running into
     *
     * @return string Operating-system family used to interpret request metadata
     */
    public function getOperatingSystem(): string
    {
        return $this->operatingSystem;
    }

    /**
     * Sets info about user running API from terminal/shell
     *
     * @param array<string, mixed> $server Server metadata or configuration
     * supplied to this operation
     */
    private function setUserInfo(array $server): void
    {
        $this->userInfo = new UserInfo($this->operatingSystem, $server);
    }

    /**
     * Gets info about user running API from terminal/shell
     *
     * @return UserInfo Account and authentication-stage information loaded by
     * persistence
     */
    public function getUserInfo(): UserInfo
    {
        return $this->userInfo;
    }

    /**
     * Gets input stream contents.
     *
     * @return string Input stream used to read console request data
     */
    public function getInputStream(): string
    {
        return file_get_contents("php://input");
    }
}
