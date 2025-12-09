<?php
require 'lexer.php';
require 'parser.php';

if ($argc < 2) {
    echo "Usage: php run.php fichier_programme.txt\n";
    exit;
}

$filename = $argv[1];

if (!file_exists($filename)) {
    echo "Fichier introuvable: $filename\n";
    exit;
}

$code = file_get_contents($filename);
$lexer = new Lexer($code);
$tokens = $lexer->getTokens();

foreach ($tokens as $t) {
    echo $t['type'].": ".$t['value']."\n";
}

$parser = new Parser($tokens);
$parser->parse();

echo "Compilation terminée.\n";
