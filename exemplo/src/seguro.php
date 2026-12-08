<?php
// Exemplo SEGURO - nenhum padrão de risco
$nome = filter_input(INPUT_GET, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
echo 'Olá, ' . htmlspecialchars((string) $nome, ENT_QUOTES, 'UTF-8');
