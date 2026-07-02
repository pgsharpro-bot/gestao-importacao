# Como usar este pacote

Este pacote **não é um projeto Laravel pronto** — segundo o próprio enunciado (Parte
1 e 2), é você quem precisa rodar `composer create-project` e instalar o Laravel
Boost manualmente, para que isso conte como parte da sua entrega. O que está aqui é
todo o código da aplicação (models, controllers, migrations, views, rotas, skills,
plano, README, relatório e testes) pronto para copiar dentro do projeto que você vai
criar.

## Passo a passo

### 1. Criar o projeto Laravel (Parte 1 do enunciado)
```bash
composer create-project laravel/laravel gestao-importacao
cd gestao-importacao
```
Configure o `.env` com seu banco de dados e confirme que a aplicação sobe:
```bash
php artisan serve
```

### 2. Instalar o Laravel Boost (Parte 2 do enunciado)
```bash
composer require laravel/boost --dev
php artisan boost:install
```
Isso vai criar (ou perguntar se você quer criar) uma pasta de guidelines/skills para
agentes de IA. **Depois de rodar esse comando, confira no seu projeto qual pasta o
Boost criou** (nas versões mais recentes costuma ser algo como `.ai/guidelines/` ou
uma pasta de skills própria) e mova o conteúdo da pasta `skills/` deste pacote para
lá, mantendo os 4 arquivos:
- `identidade-visual.md`
- `crud-padrao.md`
- `seguranca.md`
- `testes.md`

### 3. Copiar os arquivos deste pacote para dentro do projeto
Copie, sobrescrevendo quando pedido:
```
app/Models/*                     → seu-projeto/app/Models/
app/Http/Controllers/*           → seu-projeto/app/Http/Controllers/
app/Http/Requests/*              → seu-projeto/app/Http/Requests/
app/Http/Middleware/*            → seu-projeto/app/Http/Middleware/
database/migrations/*            → seu-projeto/database/migrations/
database/seeders/*               → seu-projeto/database/seeders/
database/factories/*             → seu-projeto/database/factories/
resources/views/*                → seu-projeto/resources/views/
routes/web.php                   → seu-projeto/routes/web.php (substitui o padrão)
tests/Feature/*                  → seu-projeto/tests/Feature/
PLANO_IMPLEMENTACAO.md           → raiz do projeto
RELATORIO.md                     → raiz do projeto
README.md                        → raiz do projeto (adapte se já existir um)
```

### 4. Registrar o middleware `admin`
No Laravel 11, os middlewares são registrados em `bootstrap/app.php`. Abra esse
arquivo no seu projeto e adicione o alias dentro de `->withMiddleware(...)`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
    ]);
})
```

Se o seu `bootstrap/app.php` ainda não tem o bloco `withMiddleware`, adicione-o (veja
o arquivo `bootstrap-app-referencia.php` incluído neste pacote como exemplo completo).

### 5. Rodar migrations e seeders
```bash
php artisan migrate --seed
```

### 6. Rodar os testes
```bash
php artisan test
```

### 7. Subir a aplicação
```bash
php artisan serve
```
Login com `admin@importa.com` / `password123` (veja mais usuários no README.md).

## Sobre os commits no Git (exigência de no mínimo 10 commits)

O enunciado pede commits **distribuídos ao longo do desenvolvimento**, justamente
para mostrar que o projeto não foi gerado de uma vez só. Como você é responsável por
revisar, corrigir e testar tudo (Parte 6 do enunciado), o jeito honesto de fazer isso
é: **revisar de verdade cada parte antes de commitar**, na ordem sugerida abaixo —
isso também é uma chance real de você entender o código, o que o professor pode
pedir para explicar na correção.

Sugestão de sequência de commits (cada um só depois de você ter revisado aquela
parte):
1. `chore: instala Laravel e configura ambiente`
2. `chore: instala e configura Laravel Boost`
3. `docs: adiciona skills de identidade visual e CRUD`
4. `docs: adiciona skills de segurança e testes`
5. `docs: adiciona plano de implementação`
6. `feat: cria migrations e models (fornecedores, produtos, pedidos)`
7. `feat: implementa autenticação (login, registro, logout)`
8. `feat: implementa CRUD de fornecedores`
9. `feat: implementa CRUD de produtos`
10. `feat: implementa CRUD de pedidos de importação com itens`
11. `feat: adiciona dashboard`
12. `feat: adiciona seeders de dados de teste`
13. `test: adiciona testes automatizados com Pest`
14. `docs: adiciona README e relatório final`

```bash
git init
git add PLANO_IMPLEMENTACAO.md
git commit -m "docs: adiciona plano de implementacao"
# ... repita adicionando só os arquivos de cada etapa, revisando antes de commitar
git remote add origin <url-do-seu-repositorio>
git push -u origin main
```
