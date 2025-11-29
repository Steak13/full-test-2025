#!/usr/bin/env php
<?php

require __DIR__.'/vendor/autoload.php';

use Symfony\Component\Config\FileLocator;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

// Building container
$container = new ContainerBuilder();
$loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/config/'));
$loader->load('services.yaml');
// Tag console commands
$container->registerForAutoconfiguration(Command::class)
    ->addTag('console.command')
    ->setpublic(true);
$container->compile();

// Running application
$application = new Application();
// Load all services tagged with 'console.command'
foreach ($container->findTaggedServiceIds('console.command') as $id => $tags) {
    $command = $container->get($id);
    $application->add($command);
}

$application->run();
