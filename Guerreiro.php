<?php

require_once 'Personagem.php';

class Guerreiro extends Personagem
{
    public function __construct()
    {
        parent::__construct('Guerreiro', 100, 20, 15);
    }

    public function aplicarAtaqueSimples(Personagem $inimigo): void
    {
        echo "Guerreiro ataca com ataque simples!\n";
        $inimigo->receberAtaque($this->getAtaque() + 5, $this);
    }

    public function aplicarAtaqueSelvagem(Personagem $inimigo): void
    {
        echo "Guerreiro ataca com ataque selvagem! Abaixou a guarda!!\n";
        $this->diminuirDefesa(10);
        $inimigo->receberAtaque($this->getAtaque() + 10, $this);
    }

    public function treinar(): void
    {
        $this->aumentarAtaque(10);
        echo "Guerreiro treinou e aumentou sua força!\n";
    }
}