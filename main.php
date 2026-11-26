<?php

require_once 'Guerreiro.php';
require_once 'Mago.php';

$guerreiro = new Guerreiro();
$mago = new Mago();

$guerreiro->aplicarAtaqueSimples($mago);
$mago->aplicarAtaqueMagico($guerreiro);
$guerreiro->treinar();
$mago->aplicarBruxaria();
$guerreiro->aplicarAtaqueSelvagem($mago);
$mago->aplicarSacrificio($guerreiro);
$guerreiro->aplicarAtaqueSimples($mago);