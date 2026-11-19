<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
use vielhuber\simplemcp\simplemcp;

// CLI mode serves requests until stdin closes.
new simplemcp(
    name: 'my-mcp-server',
    log: 'mcp-server.log',
    discovery: '.',
    auth: 'static',
    env: '.env'
);
