<?php

function e(?string $valor): string
{
  return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function url(string $caminho = ''): string
{
  return rtrim(BASE_URL, '/') . '/' . ltrim($caminho, '/');
}

function flash(string $tipo, string $mensagem): void
{
  $_SESSION['flash'] = [
    'tipo' => $tipo,
    'mensagem' => $mensagem,
  ];
}

function consumirFlash(): ?array
{
  if (!isset($_SESSION['flash'])) {
    return null;
  }

  $flash = $_SESSION['flash'];
  unset($_SESSION['flash']);

  return $flash;
}