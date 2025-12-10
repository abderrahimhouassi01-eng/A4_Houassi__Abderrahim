<?php
class Parser {
    private $tokens;
    private $pos = 0;
    private $currentToken;

    public function __construct($tokens) {
        $this->tokens = $tokens;
        $this->currentToken = $tokens[0];
    }

    private function eat($tokenType) {
        if ($this->currentToken['type'] == $tokenType) {
            $this->pos++;
            $this->currentToken = $this->tokens[$this->pos] ?? ['type'=>'EOF','value'=>null];
        } else {
            echo "[ERREUR SYNTAXIQUE] Attendu: $tokenType, obtenu: ".$this->currentToken['type']."\n";
            $this->pos++;
            $this->currentToken = $this->tokens[$this->pos] ?? ['type'=>'EOF','value'=>null];
        }
    }

    public function parse() {
        while ($this->currentToken['type'] != 'EOF') {
            $this->statement();
        }
    }

    private function statement() {
        switch($this->currentToken['type']) {
            case 'ABDERRAHIM':
                $this->eat('ABDERRAHIM');
                if ($this->currentToken['type'] == 'HOUASSI') $this->eat('HOUASSI');
                break;

            case 'VAR':
                $this->eat('VAR');
                $this->eat('IDENT');
                break;

            case 'IDENT':
                $this->assignment();
                break;

            case 'WHILE':
                $this->eat('WHILE');
                $this->eat('LPAR');
                $this->eat('IDENT');
                if (in_array($this->currentToken['type'], ['LT','GT'])) {
                    $this->eat($this->currentToken['type']);
                }
                $this->eat('NUMBER');
                $this->eat('RPAR');
                $this->eat('LBRACE');
                $this->eat('RBRACE');
                break;

            default:
                echo "[ERREUR SYNTAXIQUE] Instruction inconnue: ".$this->currentToken['type']."\n";
                $this->pos++;
                $this->currentToken = $this->tokens[$this->pos] ?? ['type'=>'EOF','value'=>null];
        }
    }

    private function assignment() {
        // Gestion expressions simples y = y + 1
        $this->eat('IDENT');
        $this->eat('ASSIGN');
        while (in_array($this->currentToken['type'], ['IDENT','NUMBER','PLUS','MINUS'])) {
            $this->eat($this->currentToken['type']);
        }
    }
}
