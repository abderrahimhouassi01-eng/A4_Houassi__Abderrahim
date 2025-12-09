<?php
class Lexer {
    private $input;
    private $pos = 0;
    private $currentChar;
    private $keywords = ['var', 'while', 'Abderrahim', 'Houassi'];

    public function __construct($input) {
        $this->input = str_replace(["\r","\t"], "", $input);
        $this->currentChar = $this->input[0] ?? null;
    }

    private function advance() {
        $this->pos++;
        $this->currentChar = $this->pos < strlen($this->input) ? $this->input[$this->pos] : null;
    }

    private function skipWhitespace() {
        while ($this->currentChar !== null && ctype_space($this->currentChar)) {
            $this->advance();
        }
    }

    private function number() {
        $result = '';
        while ($this->currentChar !== null && ctype_digit($this->currentChar)) {
            $result .= $this->currentChar;
            $this->advance();
        }
        return ['type' => 'NUMBER', 'value' => $result];
    }

    private function identifier() {
        $result = '';
        while ($this->currentChar !== null && (ctype_alpha($this->currentChar) || ctype_digit($this->currentChar) || $this->currentChar == '_')) {
            $result .= $this->currentChar;
            $this->advance();
        }
        if (in_array($result, $this->keywords)) return ['type' => strtoupper($result), 'value' => $result];
        return ['type' => 'IDENT', 'value' => $result];
    }

    public function getTokens() {
        $tokens = [];
        while ($this->currentChar !== null) {
            $this->skipWhitespace();
            if ($this->currentChar === null) break;

            if (ctype_alpha($this->currentChar)) {
                $tokens[] = $this->identifier();
                continue;
            }

            if (ctype_digit($this->currentChar)) {
                $tokens[] = $this->number();
                continue;
            }

            switch ($this->currentChar) {
                case '=': $tokens[] = ['type'=>'ASSIGN','value'=>'=']; break;
                case '+': $tokens[] = ['type'=>'PLUS','value'=>'+']; break;
                case '-': $tokens[] = ['type'=>'MINUS','value'=>'-']; break;
                case '<': $tokens[] = ['type'=>'LT','value'=>'<']; break;
                case '>': $tokens[] = ['type'=>'GT','value'=>'>']; break;
                case '(': $tokens[] = ['type'=>'LPAR','value'=>'(']; break;
                case ')': $tokens[] = ['type'=>'RPAR','value'=>')']; break;
                case '{': $tokens[] = ['type'=>'LBRACE','value'=>'{']; break;
                case '}': $tokens[] = ['type'=>'RBRACE','value'=>'}']; break;
                default:
                    echo "[ERREUR LEXICALE] Caractère inconnu: ".$this->currentChar."\n";
            }
            $this->advance();
        }
        $tokens[] = ['type'=>'EOF','value'=>null];
        return $tokens;
    }
}
