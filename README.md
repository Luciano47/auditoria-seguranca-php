# Auditoria de Segurança PHP (simples)

Script em PHP que varre um projeto em busca de padrões de risco no código: uso direto de `$_GET`/`$_POST`/`$_REQUEST`/`$_COOKIE`, `eval()`, `system()`, `exec()`, `shell_exec()`, `passthru()`, inclusão de arquivo a partir de entrada do usuário (LFI/RFI) e `unserialize()` com entrada do usuário.

Uso educacional: ele **aponta** onde olhar, com arquivo e número da linha — a correção continua sendo responsabilidade de quem mantém o código.

## Como usar

```bash
# Varrer a pasta ./src ao lado do script (ou o próprio diretório, se src não existir)
php audit.php

# Varrer um projeto específico
php audit.php /caminho/do/projeto
```

- Imprime um `[ALERTA]` por ocorrência, com arquivo, linha e explicação.
- No final, mostra o resumo: quantos arquivos foram analisados e quantos alertas surgiram.
- **Código de saída:** `1` se houve alertas, `0` se limpo, `2` se o diretório não existir — dá para usar em CI.

## Exemplo incluído

Na pasta `exemplo/src` há um arquivo propositalmente vulnerável e um seguro:

```bash
php audit.php exemplo/src
# [ALERTA] .../vulneravel.php:3: Uso de $_GET detectado...
# ...
# Arquivos PHP analisados: 2
# Alertas encontrados: 7
```

## Correções nesta versão

- **Quebrava se a pasta `src` não existisse** (`RecursiveDirectoryIterator` lançava exceção) — agora valida o diretório, aceita o caminho como argumento e avisa com mensagem clara.
- **Não mostrava onde estava o problema** — agora cada alerta traz o **número da linha**.
- **Só detectava a primeira ocorrência de cada padrão por arquivo** (`preg_match`) — agora varre linha a linha e reporta todas.
- **Padrão de inclusão frágil** (`include($_` apenas) — agora cobre `include`/`require` (com e sem parênteses, `_once` inclusive) a partir de superglobal.
- **Padrões novos:** `$_REQUEST`, `$_COOKIE`, `shell_exec()`, `passthru()` e `unserialize()` com entrada do usuário.
- **Iteração mais segura:** `SKIP_DOTS`, extensão `.php` sem diferenciar maiúsculas, leitura com verificação de erro e o próprio `audit.php` fora da varredura.
- **Resumo e código de saída** ao final, para uso manual ou em automação.

## Aviso

Ferramenta simples, baseada em expressões regulares. Ela não substitui uma análise de segurança completa nem um scanner dedicado.
