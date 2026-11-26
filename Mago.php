<?php

require_once 'Personagem.php';

class Mago extends Personagem
{
    public function __construct()
    {
        parent::__construct('Mago', 100, 25, 10);
    }

    public function aplicarAtaqueMagico(Personagem $inimigo): void
    {
        echo "Mago ataca com ataque mágico! Defesa aumentada\n";
        $this->aumentarDefesa(10);
        $inimigo->receberAtaque($this->getAtaque(), $this);
    }

    public function aplicarSacrificio(Personagem $inimigo): void
    {
        echo "Mago ataca com sacrificio\n";
        $this->diminuirVida(80);
        echo "Vida do Mago após sacrifício: {$this->getVida()}\n";
        $inimigo->receberAtaque($this->getAtaque(), $this);
        $this->aumentarAtaque(60); // o poder extra fica para os próximos ataques
    }

    public function aplicarBruxaria(): void
    {
        $this->aumentarVida(20);
        echo "Mago usou bruxaria e recuperou vida!\n";
    }
}