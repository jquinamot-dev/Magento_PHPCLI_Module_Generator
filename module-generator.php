#!/usr/bin/env php
<?php
// Ensure script runs in CLI
if (php_sapi_name() != "cli") {
    exit("Run this script from the command line.\n");
}

// Ask for Vendor and Module Name
echo "Enter Vendor Name (e.g., Jeland): ";
$vendor = trim(fgets(STDIN));

echo "Enter Module Name (e.g., QuickView): ";
$module = trim(fgets(STDIN));

// Ask for admin config
echo "Include admin config? (yes/no): ";
$adminConfig = strtolower(trim(fgets(STDIN))) === 'yes';

// Define base module path
$basePath = __DIR__ . "/app/code/$vendor/$module";

// Create directories
$dirs = [
    "$basePath/etc",
    "$basePath/Block",
    "$basePath/Controller",
    "$basePath/view/frontend/templates",
    "$basePath/view/frontend/layout",
    "$basePath/view/frontend/web/css"
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        echo "Created directory: $dir\n";
    }
}

// Create registration.php
$registration = <<<PHP
<?php
use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    '$vendor\\$module',
    __DIR__
);
PHP;

file_put_contents("$basePath/registration.php", $registration);
echo "Created registration.php\n";

// Create module.xml
$moduleXml = <<<XML
<?xml version="1.0"?>
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:noNamespaceSchemaLocation="urn:magento:framework:Module/etc/module.xsd">
    <module name="$vendor_$module" setup_version="1.0.0"/>
</config>
XML;

file_put_contents("$basePath/etc/module.xml", $moduleXml);
echo "Created etc/module.xml\n";

// Optional admin config
if ($adminConfig) {
    $systemXml = <<<XML
<?xml version="1.0"?>
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:noNamespaceSchemaLocation="urn:magento:module:Magento_Config:etc/system_file.xsd">
    <system>
        <section id="{$module}_settings" translate="label" sortOrder="900" showInDefault="1" showInWebsite="1" showInStore="1">
            <label>{$module} Settings</label>
            <tab>general</tab>
            <resource>{$vendor}_{$module}::config</resource>
        </section>
    </system>
</config>
XML;

    file_put_contents("$basePath/etc/adminhtml/system.xml", $systemXml);
    echo "Created etc/adminhtml/system.xml\n";
}

// Summary
echo "\nModule $vendor\\$module has been generated in $basePath\n";
