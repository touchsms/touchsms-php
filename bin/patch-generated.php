<?php

declare(strict_types=1);

// Jane's models have no constructor. Add one to the shared trait so models
// can still be built from an array: new OutboundMessage(['to' => '...']).

$file = __DIR__ . '/../generated/Runtime/AdditionalAndPatternProperties.php';
$anchor = "    private array \$extraProperties = [];\n";
$constructor = <<<'PHP'

    public function __construct(iterable $values = [])
    {
        foreach ($values as $key => $value) {
            $this->offsetSet($key, $value);
        }
    }

PHP;

$code = file_get_contents($file);

if (str_contains($code, 'function __construct')) {
    exit(0);
}

if (1 !== substr_count($code, $anchor)) {
    fwrite(STDERR, "Cannot patch {$file}: anchor not found\n");
    exit(1);
}

file_put_contents($file, str_replace($anchor, $anchor . $constructor, $code));
