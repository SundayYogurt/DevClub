<?php
// public/index.php
// This file is the single entry point for the application.
// It includes the router and dispatches the request to the appropriate controller.

require_once __DIR__ . '/../src/core/Router.php';

Router::dispatch();
