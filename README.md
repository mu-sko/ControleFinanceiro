# 💰 Controle Financeiro

Sistema web de controle financeiro pessoal: contas bancárias, categorias, fontes de renda e movimentações de entrada e saída, com saldo atualizado automaticamente.

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)

Meu primeiro projeto full stack, desenvolvido durante o curso de Programação Web (PHP com MySQL), com 58 horas de carga.

## Funcionalidades

- **Cadastro e login** de usuários, com validação no front-end (JavaScript/jQuery) e no back-end (PHP)
- **Categorias** de receita e despesa
- **Contas bancárias** com saldo próprio
- **Empresas / fontes de renda**
- **Movimentações** de entrada e saída que atualizam o saldo da conta
- **Consulta com filtro** por tipo e período
- **Painel inicial** com total de entradas, total de saídas e últimos lançamentos
- **Meus dados**: edição do perfil do usuário

## Arquitetura

```
ControleFinanceiro/
├── DAO/            # acesso a dados: uma classe por entidade
│   ├── Conexao.php     # conexão PDO única (Singleton)
│   ├── UsuarioDAO.php
│   ├── ContaDAO.php
│   ├── CategoriaDAO.php
│   ├── EmpresaDAO.php
│   ├── MovimentoDAO.php
│   └── UtilDAO.php     # sessão e utilitários
├── DER/            # modelo do banco (MySQL Workbench) e scripts SQL
└── financeiro/     # páginas e assets (Bootstrap, Font Awesome)
```

**Destaques técnicos**

- **Padrão DAO + POO**: as regras de acesso a dados ficam isoladas das telas.
- **Conexão Singleton com PDO** e `ERRMODE_EXCEPTION`.
- **Prepared statements** (`bindValue`) em todas as consultas, o que protege contra SQL injection.
- **Transações**: lançar ou excluir uma movimentação grava o movimento e atualiza o saldo da conta dentro de um `beginTransaction` / `commit`, com `rollBack` em caso de erro. Assim o saldo nunca fica inconsistente.
- **Banco modelado** com DER e scripts de `SELECT` com `JOIN`, filtros e agregações (`SUM`).

## Banco de dados

Tabelas: `tb_usuario`, `tb_conta`, `tb_categoria`, `tb_empresa` e `tb_movimento`. Cada movimento referencia usuário, conta, categoria e empresa. O modelo completo está em [`DER/`](DER/).

## Como rodar

1. Instale um ambiente PHP + MySQL (XAMPP, WAMP ou Laragon).
2. Crie o banco `db_financeiro_ead` a partir do modelo em `DER/`.
3. Ajuste as credenciais em `DAO/Conexao.php`.
4. Coloque o projeto na pasta do servidor (ex.: `htdocs`) e acesse `http://localhost/ControleFinanceiro/financeiro/login.php`.

## Próximos passos

- [ ] Guardar senhas com `password_hash()` / `password_verify()` (hoje são comparadas em texto puro)
- [ ] Mover as credenciais do banco para variáveis de ambiente (`.env`)
- [ ] Gráficos de gastos por categoria no painel
- [ ] Exportar movimentações em CSV

## Autor

**Murilo Senhorini**: estudante de Engenharia de Software (UniFil)
[LinkedIn](https://www.linkedin.com/in/murilo-senhorini/) · [GitHub](https://github.com/mu-sko)
