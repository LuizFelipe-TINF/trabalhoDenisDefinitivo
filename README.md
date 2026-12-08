# Los Pollos Hermanos Tech


CRIAR PASTA HTACCESS

RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [L]


Trabalho de lab de programação.

Site institucional de uma empresa fictícia de segurança digital inspirada no universo Los Pollos Hermanos, com vitrine pública de produtos integrada ao MySQL e painel administrativo com login.

## Integrantes

- Fiuza
- Luiz
- Mendes
- Otavio

## Tecnologias

- PHP 8 (orientado a objetos, padrão MVC, sem frameworks)
- MySQL / MariaDB com PDO e consultas preparadas
- HTML, CSS e JavaScript puros
- Apache com `mod_rewrite` (XAMPP)

## Requisitos

- XAMPP (ou Apache + PHP 8 + MySQL/MariaDB)
- Extensões PHP: `pdo_mysql`, `fileinfo` e `mbstring` (já vêm ativas no XAMPP)

## Como executar localmente

1. Copie a pasta `los-pollos-tech` para `C:\xampp\htdocs\`. O endereço precisa ser exatamente `http://localhost/los-pollos-tech/`, porque o caminho base está definido em `index.php`.
2. Abra o painel do XAMPP e inicie o **Apache** e o **MySQL**.
3. Importe o banco (veja abaixo).
4. Acesse `http://localhost/los-pollos-tech/`.

## Banco de dados

### Importar o SQL

Pelo phpMyAdmin: abra `http://localhost/phpmyadmin`, clique em **Importar**, escolha o arquivo `los_pollos_tech.sql` e execute.

Ou pelo terminal:

```
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < los_pollos_tech.sql
```

O script cria o banco `los_pollos_tech`. Todas as tabelas são recriadas durante a importação (`DROP TABLE IF EXISTS`) e recebem os dados de exemplo presentes no arquivo SQL. **Atenção:** importar novamente o arquivo pode apagar os registros cadastrados anteriormente, incluindo usuários, categorias e produtos.

### Tabelas novas

| Tabela | Campos principais | Restrições |
|---|---|---|
| `usuarios` | id, nome, email, senha (hash), criado_em | PK, `email` único |
| `categorias` | id, nome, descricao, criado_em | PK, `nome` único |
| `produtos` | id, categoria_id, nome, descricao, preco, imagem, criado_em | PK, FK `categoria_id` → `categorias.id` com `ON DELETE RESTRICT`, índices em `categoria_id` e `nome`, `preco >= 0` |

### Configurar a conexão

Os dados de acesso ficam em `config/Database.php`:

```php
private static $host = "localhost";
private static $db_name = "los_pollos_tech";
private static $username = "root";
private static $password = "";
```

Altere esses valores se o seu MySQL usar outro usuário ou senha.

## Estrutura de pastas

```
los-pollos-tech/
├── index.php              rotas e carregamento automático das classes
├── .htaccess              envia todas as URLs para o index.php
├── los_pollos_tech.sql    script do banco
├── config/Database.php    conexão PDO
├── controllers/           um controller por área do site
├── models/                acesso ao banco, um model por tabela
└── views/
    ├── layout/            cabeçalho, rodapé e partes reaproveitadas
    ├── admin/             telas do painel (login, categorias, produtos, usuários)
    ├── produtos/          vitrine pública
    ├── css/ js/ img/      arquivos estáticos
    └── img/produtos/      imagens enviadas pelo painel (com .htaccess que bloqueia scripts)
```

## Funcionalidades públicas

- Páginas institucionais: Início, Sobre, Serviços, Equipe, Relatórios e Contato
- Formulário de contato salvo no banco
- Relatórios confidenciais liberados pela credencial de diretoria (CRISTAL). Essa credencial faz parte da brincadeira do site e **não** dá acesso ao painel administrativo
- **Vitrine de produtos** (`/produtos`): lista com imagem, nome, descrição resumida e preço, filtro por categoria, página de detalhes (`/produtos/ver?id=`) e mensagens para lista vazia e para produto inexistente
- Link discreto "Área restrita" no rodapé

Visitantes não conseguem cadastrar, editar nem excluir nada: todas as rotas `/admin/*` exigem login.

## Funcionalidades administrativas

Acesso: `http://localhost/los-pollos-tech/admin`

- **Login e logout**, com senha verificada por `password_verify()`, ID de sessão regenerado após o login e sessão encerrada após 30 minutos sem uso
- **Painel** com o total de produtos, categorias e usuários
- **Categorias**: cadastrar, listar, ver, editar e excluir. A exclusão é bloqueada enquanto houver produtos vinculados
- **Produtos**: cadastrar, listar, ver, editar e excluir, sempre com uma categoria vinculada
- **Upload de imagens**: aceita JPG, PNG ou WEBP de até 2 MB. O sistema confere a extensão, o tipo real do arquivo (MIME) e se é uma imagem válida, e gera um nome único para cada arquivo. Ao trocar a imagem ou excluir o produto, o arquivo antigo é apagado
- **Usuários**: listar e cadastrar administradores. As senhas são guardadas com `password_hash()`
- Todos os formulários do painel têm token CSRF e validação no servidor

## Credenciais de teste

adm
adm@gmail.com
12345678

## Roteiro de testes

| Área | Teste | Resultado esperado |
|---|---|---|
| Autenticação | Login com e-mail e senha corretos | Abre o painel com "Bem-vindo" |
| | Senha incorreta | Volta ao login com "E-mail ou senha incorretos" |
| | Botão **Sair** | Volta ao login, e `/admin` deixa de abrir |
| | Abrir `/admin/produtos` sem login | Redireciona para o login |
| | Ficar 30 minutos sem usar o painel | "Sua sessão expirou" |
| Categorias | Cadastrar, editar, ver e excluir | Mensagens de sucesso e dados atualizados |
| | Excluir categoria com produtos | Exclusão bloqueada, com mensagem de erro |
| Produtos | Cadastrar com e sem imagem | Produto aparece na lista e na vitrine |
| | Editar e trocar a imagem | Nova imagem exibida, arquivo antigo removido |
| | Enviar arquivo `.php` ou imagem acima de 2 MB | Envio recusado |
| | Excluir | Produto e imagem removidos |
| Vitrine | `/produtos` e filtro por categoria | Mostra apenas os produtos da categoria |
| | `/produtos/ver?id=999` | Página 404 |
| | Sem produtos cadastrados | "Nenhum produto cadastrado por enquanto" |


## Easter eggs (spoilers!)

O cartão da home tem uma segunda camada. Passe o cursor sobre ela para ver o "nível -2".
Digite `heisenberg` em qualquer página (fora de campos de texto).
Clique 5 vezes no logo para ativar o modo subsolo: o site inteiro troca o amarelo pelo azul. Repita para voltar.
A credencial do arquivo restrito está nos valores da página Sobre. Leia as iniciais de cima para baixo: `CRISTAL`.
Ela libera o Projeto Heisenberg e o Projeto Superlab.
Tarjas de censura nos relatórios e dossiês: algumas saem com um clique, outras nunca.
O depoimento de Hector S. e o botão do conselho consultivo tocam um sino de verdade.
Abra o console do navegador.
