<?php

function loadProjectEnv(): array
{
    $envPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . ".env";

    if (!is_file($envPath)) {
        throw new RuntimeException("Project .env file not found at: $envPath");
    }

    $config = parse_ini_file($envPath, false, INI_SCANNER_RAW);

    if ($config === false) {
        throw new RuntimeException("Unable to read the project .env file.");
    }

    return $config;
}
