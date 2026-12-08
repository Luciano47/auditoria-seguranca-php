<?php
// Exemplo VULNERÁVEL (proposital) - apenas para testar o audit.php
$nome = $_GET['nome'];
include($_GET['pagina']);
eval($_POST['codigo']);
system($_GET['cmd']);
