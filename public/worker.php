<?php
// Deliver the worker as JavaScript. It needs to compile code, but not to make
// network requests, load other scripts or start more workers.
header('Content-Type: text/javascript; charset=utf-8');
header("Content-Security-Policy: default-src 'none'; script-src 'unsafe-eval'; connect-src 'none'; worker-src 'none'");
readfile(__DIR__ . '/../includes/runner.worker.js');
