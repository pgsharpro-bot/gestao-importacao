# ImportaGestor — Sistema de Gestão de Importação de Produtos

Aplicação web desenvolvida em Laravel 11 + Laravel Boost para gerenciar fornecedores
estrangeiros, catálogo de produtos importados e pedidos de importação com
acompanhamento de status (pendente, em trânsito, alfândega, entregue, cancelado).

## Descrição da aplicação

Permite:
- Cadastrar e gerenciar **fornecedores** internacionais.
- Cadastrar e gerenciar **produtos** vinculados a fornecedores.
- Criar **pedidos de importação** com múltiplos itens, com cálculo automático do
  valor total do pedido.
- Acompanhar o status de cada pedido em um dashboard com indicadores gerais.
- Controle de acesso: qualquer usuário logado pode criar/editar; apenas
  administradores podem excluir registros.

## Tecnologias utilizadas

- PHP 8.2+ / Laravel 11
- Laravel Boost (ferramentas de apoio ao desenvolvimento com IA)
- Blade + Bootstrap 5
- Eloquent ORM + MySQL
- Pest (testes automatizados)

## Instalação

> Este repositório contém o código da aplicação para ser copiado dentro de um
> projeto Laravel recém-criado. Veja `INSTRUCOES_DE_USO.md` se você recebeu isto
> como um pacote separado do projeto Laravel base.

1. Clone o repositório:
   ```bash
   git clone <url-do-repositorio>
   cd gestao-importacao
   ```

2. Instale as dependências PHP:
   ```bash
   composer install
   ```

3. Copie o arquivo de ambiente e gere a chave da aplicação:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure o banco de dados no `.env` (exemplo com MySQL):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=gestao_importacao
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Crie o banco de dados `gestao_importacao` no seu servidor MySQL.

6. Rode as migrations e os seeders:
   ```bash
   php artisan migrate --seed
   ```

7. Suba o servidor de desenvolvimento:
   ```bash
   php artisan serve
   ```

8. Acesse `http://localhost:8000` no navegador.

## Usuários de teste

Criados automaticamente pelo `UserSeeder`:

| E-mail                 | Senha        | Perfil     |
|-------------------------|--------------|------------|
| admin@importa.com       | password123  | admin      |
| operador@importa.com    | password123  | operador   |

Apenas o perfil **admin** consegue excluir fornecedores, produtos e pedidos.

## Rodando os testes

```bash
php artisan test
```

ou

```bash
./vendor/bin/pest
```

## Estrutura de pastas relevante

```
app/Models/            Models Eloquent (User, Supplier, Product, ImportOrder, ImportOrderItem)
app/Http/Controllers/  Controllers do CRUD e autenticação
app/Http/Requests/     Form Requests de validação
database/migrations/   Migrations do banco
database/seeders/      Seeders (usuários, fornecedores, produtos, pedidos de exemplo)
resources/views/       Views Blade
routes/web.php         Rotas da aplicação
skills/                Skills usadas para orientar a IA durante o desenvolvimento
tests/Feature/         Testes automatizados (Pest)
PLANO_IMPLEMENTACAO.md Plano de implementação elaborado antes do desenvolvimento
RELATORIO.md           Relatório do processo de desenvolvimento com IA
```
