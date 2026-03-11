# Task Manager - Inovcorp

Mini-aplicação de gestão de tarefas por projeto, desenvolvida como teste técnico.

## 🚀 Tecnologias Essenciais
* **Backend:** Laravel 12.x, PHP 8.2+, SQLite
* **Frontend:** Vue 3 (Composition API), TypeScript, TailwindCSS 4, Pinia, Vue Router
* **Testes:** PHPUnit (Backend), Vitest (Frontend)

## 📦 Instruções de Instalação

### 1. Requisitos
Certifique-se de ter instalado em sua máquina:
* PHP >= 8.2 e Composer
* Node.js v20+ e NPM

### 2. Setup do Backend (Laravel)
Abra um terminal na pasta raiz do projeto (`task-manager`) e execute:

```bash
# Instalar dependências do PHP
composer install

# Criar o arquivo de ambiente
cp .env.example .env

# Gerar a chave da aplicação
php artisan key:generate

# Criar o banco de dados (SQLite) e popular com dados falsos (Seeders)
php artisan migrate --seed

# Iniciar o servidor local
php artisan serve
```
O backend ficará disponível em `http://localhost:8000`.

### 3. Setup do Frontend (Vue)
Abra um **novo terminal**, navegue para a pasta `frontend` e execute:

```bash
cd frontend

# Instalar dependências do Node
npm install

# Iniciar o servidor de desenvolvimento
npm run dev
```
Acesse a aplicação no navegador pelo link fornecido no terminal (ex: `http://localhost:5173`).

---

## 🛠️ Decisões Técnicas Relevantes

1. **API Resources & Form Requests**
   Em vez de expor os Models diretamente do banco de dados, utilizou-se `ProjectResource` e `TaskResource` para formatar os JSONs, criando campos computados vitais para a UI (como `is_overdue`). Toda a validação central ficou em Form Requests (`StoreProjectRequest`, etc) para devolver o erro padrão 422 sem poluir os controllers.

2. **Query Filtering & Scopes**
   A filtragem de tarefas do projeto foi implementada utilizando o método `when()` do Eloquent em combinação com os query parameters (`?status=todo`), garantindo a montagem limpa e condicional da consulta. As tarefas atrasadas são filtradas utilizando o padrão Local Scope (`scopeOverdue`).

3. **Arquitetura do Frontend (Composition API)**
   Optou-se pelo isolamento rigoroso da reatividade em arquivos `composables/` (`useProjects` e `useTasks`). Ambos funcionam como repositórios lidando com status de Loading, Fetch e Tratamento de Erros, mantendo as Views Vue extremamente fáceis de ler.

4. **Testability (PHPUnit & Vitest)**
   O backend foi coberto por extensivos testes de *Feature* em `ProjectApiTest.php`, englobando inserção, relacionamentos e filtros. No frontend, mockamos a API nativa utilizando o `Vitest` no wrapper do composable.

5. **Responsividade Mobile-First (Pleno)**
   A interface usou classes flexbox do Tailwind (`grid-cols-1 md:grid-cols-2`) construída em design mobile-first e escalando perfeitamente para desktop.

6. **Limpeza de Boilerplate e Clean Code**
   Arquivos padrões irrelevantes gerados pelo Laravel (Migrations de `cache_table`, `jobs_table`, `users_table` e models associados) foram excluídos para manter o escopo estritamente focado no domínio exigido (Projetos e Tarefas). Além disso, todo o código fonte foi rigorosamente documentado com `PHPDocs` e `JSDocs` em português técnico.

---

## ⚠️ O que ficou por implementar (e porquê)

Estes itens pertencem ao escopo do Nível Pleno, mas foram omitidos nesta etapa da entrega a fim de manter o escopo alinhado à exigência essencial do teste:

* **Backend:**
  * **Paginação com Cursor/Offset:** A query do Eloquent ainda utiliza `get()` puro. Considerando o estágio do projeto, optou-se por focar nas Validações e Relacionamentos ao invés de configurar o metadata do `paginate()` no API Resource.
  * **Rate Limiting:** A API não protege atualmente contra DDoSs ou abusos do endpoint.

* **Frontend:**
  * **Optimistic Updates:** Quando uma task tem o status atualizado ou é deletada, a interface ainda depende do resolvedor da Promise do composable. As atualizações não ocorrem antes do input de sucesso da API.
  * **Debounce nos filtros:** O select reage perfeitamente instantâneo ao evento `watch()`. No entanto, para digitações textuais densas exigiria integração do pacote `lodash-es` ou utilitário customizado para atrasar o evento.
  * **Animações e Transições complexas do Vue:** Decisão técnica pela eficiência utilizando apenas os utilitários de transições nativos do Tailwind como `transition-colors`, `animate-pulse` e `transition-opacity`.
