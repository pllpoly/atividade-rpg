<?php

abstract class Personagem
{
    public function __construct(
        private string $nome,
        private int $vida,
        private int $ataque,
        private int $defesa
    ) {}

    public function getNome(): string { return $this->nome; }
    public function getVida(): int { return $this->vida; }
    public function getAtaque(): int { return $this->ataque; }
    public function getDefesa(): int { return $this->defesa; }

    protected function aumentarVida(int $valor): void { $this->vida += $valor; }
    protected function diminuirVida(int $valor): void { $this->vida = max(0, $this->vida - $valor); }

    protected function aumentarAtaque(int $valor): void { $this->ataque += $valor; }
    protected function diminuirAtaque(int $valor): void { $this->ataque = max(0, $this->ataque - $valor); }

    protected function aumentarDefesa(int $valor): void { $this->defesa += $valor; }
    protected function diminuirDefesa(int $valor): void { $this->defesa = max(0, $this->defesa - $valor); }

    public function receberAtaque(int $ataque, Personagem $inimigo): void
    {
        $dano = max(0, $ataque - $this->defesa);
        $this->diminuirVida($dano);

        if ($this->vida === 0) {
            echo "{$this->nome} morreu!\n";
            return;
        }

        echo "{$this->nome}: {$this->vida} | {$inimigo->getNome()}: {$inimigo->getVida()}\n";
    }
}