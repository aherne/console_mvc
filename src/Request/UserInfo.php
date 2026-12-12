<?php

namespace Lucinda\ConsoleSTDOUT\Request;

/**
 * Detects information about user API is ran by
 */
class UserInfo
{
    /**
     * Name identifying the selected entry
     */
    private string $name;
    /**
     * Whether the current operating-system user has superuser privileges
     */
    private bool $isSuper = false;

    /**
     * Detects info by operating system name
     *
     * @param string $operatingSystem Operating-system family used to interpret
     * request metadata
     * @param array<string, mixed> $server Server metadata or configuration
     * supplied to this operation
     */
    public function __construct(string $operatingSystem, array $server)
    {
        $this->setName($server);
        $this->setIsSuper($operatingSystem);
    }

    /**
     * Detects running user name
     *
     * @param array $server Server metadata or configuration supplied to this
     * operation
     */
    private function setName(array $server): void
    {
        if (function_exists("posix_getpwuid")) {
            $this->name = posix_getpwuid(posix_geteuid())["name"];
        } elseif (!empty($server["USER"])) {
            $this->name = $server["USER"];
        } else {
            $this->name = get_current_user();
        }
    }

    /**
     * Gets name of user that runs API
     *
     * @return string Name identifying the selected entry
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Checks if running user is root/superuser by operating system
     *
     * @param string $operatingSystem Operating-system family used to interpret
     * request metadata
     */
    private function setIsSuper(string $operatingSystem): void
    {
        if (stripos($operatingSystem, "win") === 0) {
            $result = (string) shell_exec("net session");
            if ($result && !str_contains($result, "Access is denied.")) {
                $this->isSuper = true;
            }
        } else {
            $this->isSuper = ($this->name == "root");
        }
    }

    /**
     * Gets if running user is root/superuser
     *
     * @return bool Whether the current operating-system user has superuser
     * privileges
     */
    public function isSuper(): bool
    {
        return $this->isSuper;
    }
}
