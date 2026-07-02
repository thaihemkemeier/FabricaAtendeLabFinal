<?php
  abstract class BaseController
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }
    protected function view(string $arquivo, array $dados = []): void
    {
        extract($dados);
        require __DIR__ . '/../Views/' . $arquivo . '.php';
    }
    protected function redirect(string $destino): void
    {
        header('Location: ' . url($destino));
        exit;
    }
}