# Plano de Implementação — Sistema de Gestão de Importação de Produtos

## 1. Contexto

### 1.1 Objetivo da aplicação
Desenvolver um sistema web para gerenciar o processo de importação de produtos de
fornecedores estrangeiros, permitindo cadastrar fornecedores, produtos e pedidos de
importação, acompanhando o status de cada pedido desde a solicitação até a entrega.

### 1.2 Problema que resolve
Pequenas e médias empresas que importam produtos costumam controlar fornecedores,
produtos e pedidos em planilhas soltas, sem histórico organizado nem visão do status
de cada importação (pendente, em trânsito, na alfândega, entregue). Isso gera perda
de informação, dificuldade de rastrear atrasos e falta de visão consolidada do valor
total importado. O sistema centraliza esses dados em um único lugar.

### 1.3 Público-alvo
Pequenas empresas importadoras e seus operadores responsáveis por compras
internacionais, que precisam registrar fornecedores, catalogar produtos importados e
acompanhar pedidos de importação em andamento.

## 2. Escopo

### 2.1 Funcionalidades
- Autenticação de usuários (login/logout), com dois perfis: administrador e operador.
- CRUD completo de Fornecedores (nome, país, e-mail de contato, telefone).
- CRUD completo de Produtos (nome, SKU, categoria, preço unitário, fornecedor vinculado).
- CRUD completo de Pedidos de Importação (fornecedor, status, datas, itens do pedido,
  valor total calculado automaticamente a partir dos itens).
- Dashboard inicial com indicadores simples (total de pedidos por status, valor total
  importado no período).
- Paginação e mensagens de feedback em todas as listagens.

### 2.2 Entidades do banco
- **users**: id, name, email, password, role (admin | operador), timestamps.
- **suppliers**: id, name, country, contact_email, phone, timestamps.
- **products**: id, name, sku, category, description, unit_price, supplier_id (FK), timestamps.
- **import_orders**: id, order_number, supplier_id (FK), user_id (FK, quem criou),
  status (pendente | em_transito | alfandega | entregue | cancelado), order_date,
  expected_arrival_date, total_value, timestamps.
- **import_order_items**: id, import_order_id (FK), product_id (FK), quantity,
  unit_price, timestamps.

### 2.3 Telas
1. Login / Registro
2. Dashboard (resumo geral)
3. Fornecedores — listagem, criar, editar, visualizar
4. Produtos — listagem, criar, editar, visualizar
5. Pedidos de Importação — listagem, criar (com itens), editar, visualizar detalhado

### 2.4 Ordem de implementação
1. Configuração do projeto (Laravel + Laravel Boost)
2. Skills (Identidade Visual, CRUD, Segurança, Testes)
3. Plano de Implementação (este documento)
4. Modelagem do banco (migrations + models + relacionamentos)
5. Autenticação
6. CRUD de Fornecedores
7. CRUD de Produtos
8. CRUD de Pedidos de Importação (com itens)
9. Dashboard
10. Seeders de dados de teste
11. Testes automatizados (Pest)
12. Revisão final, README e RELATORIO.md

## 3. Técnico

### 3.1 Tecnologias utilizadas
- Laravel 11 (PHP 8.2+)
- Laravel Boost (ferramentas de apoio ao desenvolvimento assistido por IA, incluindo
  servidor MCP para o agente de IA consultar rotas, schema do banco e executar tinker)
- Blade + Bootstrap 5 para as views
- Eloquent ORM + MySQL
- Pest para testes automatizados

### 3.2 Riscos
- Cálculo do valor total do pedido desatualizar em relação aos itens: mitigado
  recalculando o total sempre que um item é adicionado/removido/editado.
- Exclusão de fornecedor/produto vinculado a pedidos existentes: mitigado com
  restrição de integridade referencial (`restrict on delete`) e mensagens de erro claras.
- Geração de código por IA sem revisão: mitigado seguindo a Skill de CRUD e revisando
  manualmente cada controller e migration antes do commit.

### 3.3 Critérios de aceite
- Um usuário consegue logar e ver o dashboard.
- É possível cadastrar um fornecedor, um produto vinculado a ele e um pedido de
  importação contendo esse produto.
- O valor total do pedido reflete corretamente a soma dos itens.
- Não é possível excluir um fornecedor ou produto vinculado a pedidos existentes.
- Todas as listagens são paginadas e exibem mensagens de sucesso/erro nas operações.
