# Dashboard de peças

Aplicação em PHP para acompanhar peças, materiais e cores. A área de monitoramento reúne as rotinas de atualização de registros e de inclusão de observações.

## Guia de leitura

- [Menu lateral](sidebar.php) — navegação entre as telas.
- [Peças](index.php) e [inserção](inserir_peca.php) — ponto de entrada e registro de peças.
- [Cores](cores.php) e [materiais](materiais.php) — telas de referência.
- [Monitoramento](monitoramento.php) — consulte também a [atualização](update_monitoramento.php) e as [observações](observacoes.php).

## Ambiente local

A aplicação depende de PHP e de uma conexão com banco de dados. Confira os requisitos em `config.php` e `db_connection.php` e use uma base de desenvolvimento com o esquema esperado pelas consultas. Não publique credenciais.

Com o ambiente configurado, execute na raiz do projeto:

~~~sh
php -S 127.0.0.1:8000
~~~

Abra [a página inicial](http://127.0.0.1:8000/). O servidor PHP sozinho não configura o banco de dados.

## Configuração privada

Defina as variáveis no ambiente do servidor, fora da pasta pública. O PHP não lê arquivos .env automaticamente.

- Login: `LOGIN_DB_HOST`, `LOGIN_DB_NAME`, `LOGIN_DB_USER`, `LOGIN_DB_PASSWORD`.
- Painel: `DB_PASSWORD` é obrigatória. Use uma conta com privilégios mínimos e senha própria antes de qualquer implantação.
- Relatórios por e-mail: `SMTP_HOST`, `SMTP_USER` (endereço do remetente) e `SMTP_PASSWORD`.
