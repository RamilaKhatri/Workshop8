<?php
// index.php

// Load Composer autoload
require_once "../vendor/autoload.php";

// Load database connection
require_once "../db.php";

// Load MVC files
require_once "../app/models/Student.php";
require_once "../app/controllers/StudentController.php";

use Illuminate\Filesystem\Filesystem;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;
use Illuminate\Events\Dispatcher;

// --------------------
// Blade Setup
// --------------------
$viewsPath = "../app/views";      // Path to Blade templates
$cachePath = "../cache/views";    // Path for compiled Blade files (must exist & writable)

// Ensure cache folder exists
if (!file_exists($cachePath)) {
    mkdir($cachePath, 0777, true);
}

// Filesystem & Blade compiler
$filesystem = new Filesystem();
$compiler = new BladeCompiler($filesystem, $cachePath);

// Engine Resolver
$resolver = new EngineResolver();
$resolver->register('blade', function () use ($compiler, $filesystem) {
    return new CompilerEngine($compiler, $filesystem);
});

// View Finder
$finder = new FileViewFinder($filesystem, [$viewsPath]);

// Event Dispatcher
$dispatcher = new Dispatcher();

// Blade Factory
$blade = new Factory($resolver, $finder, $dispatcher);

// --------------------
// Controller Setup
// --------------------
$studentModel = new Student($conn);
$controller = new StudentController($studentModel, $blade);

// --------------------
// Routing Logic
// --------------------
$page = $_GET['page'] ?? '';

switch ($page) {
    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store($_POST);
        break;

    case 'edit':
        $id = $_GET['id'] ?? null;
        $controller->edit($id);
        break;

    case 'update':
        $id = $_GET['id'] ?? null;
        $controller->update($id, $_POST);
        break;

    case 'delete':
        $id = $_GET['id'] ?? null;
        $controller->delete($id);
        break;

    default:
        $controller->index();
        break;
}
