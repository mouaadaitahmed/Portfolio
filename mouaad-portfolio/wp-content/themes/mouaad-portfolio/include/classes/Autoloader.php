<?php

namespace MP;

final class Autoloader
{
    private string $baseNamespace;
    private string $baseDir;

    public function __construct(string $baseNamespace, string $baseDir)
    {
        $this->baseNamespace = $baseNamespace;
        $this->baseDir = $baseDir;
        spl_autoload_register([$this, 'loadClass']);
    }

    public function loadClass(string $className): void
    {
        $namespaceParts = explode('\\', $className);

        if (count($namespaceParts) <= 1) {
            return;
        }

        if ($namespaceParts[0] !== $this->baseNamespace) {
            return;
        }

        $namespaceParts[0] = $this->baseDir;
        $classFile = implode('/', $namespaceParts) . '.php';

        if (file_exists($classFile)) {
            require_once $classFile;
        }
    }
}
