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

5. **Responsividade Mobile-First**
   A interface usou classes flexbox do Tailwind (`grid-cols-1 md:grid-cols-2`) construída em design mobile-first e escalando perfeitamente para desktop.

6. **Limpeza de Boilerplate e Clean Code**
   Arquivos padrões irrelevantes gerados pelo Laravel (Migrations de `cache_table`, `jobs_table`, `users_table` e models associados) foram excluídos para manter o escopo estritamente focado no domínio exigido (Projetos e Tarefas). Além disso, todo o código fonte foi rigorosamente documentado com `PHPDocs` e `JSDocs` em português técnico.

---

## ⚠️ O que ficou por implementar (e porquê)

Estes itens, embora não citados como bloqueantes para o MVP inicial, foram deixados para uma próxima iteração, visando focar a entrega atual na estabilidade e excelência da base do framework (relacionamentos e APIs estritas):

* **Backend:**
  * **Paginação com Cursor/Offset:** A query do Eloquent retorna todas as tarefas do projeto simultaneamente. **Porquê:** Como o foco eram as validações e robustez das respostas API, a paginação adicionaria complexidade prematura aos testes de API e aos resources que não era estritamente necessária nesta etapa.
  * **Rate Limiting:** A API não protege contra excesso de requisições. **Porquê:** Foi dada prioridade à estruturação dos endpoints RESTful primários. A implementação de Throttles faria mais sentido em um ambiente de produção (Pleno/Sênior) com autenticação pronta.

* **Frontend:**
  * **Optimistic Updates:** A interface de tarefas aguarda a resposta (Promise) positiva da API antes de alterar o estado na tela. **Porquê:** O feedback visual reativo exigido pelo teste (loading, tratativa de erros estrita e sucesso) foi plenamente atendido ao esperar o retorno real do backend. O estado otimista pode ser incluído no futuro sem retrabalho da interface base.
  * **Debounce nos filtros:** A filtragem via caixa de texto/select reage de forma síncrona aos eventos do Vue. **Porquê:** Para o volume de dados atual (poucas dezenas de tasks) a performance é nativamente tolerável. A integração de um utilitário debounce (ex: `lodash-es`) foi suspensa para não inchar o bundle desnecessariamente nesta etapa.
  * **Animações e Transições complexas do Vue:** O projeto utiliza apenas transições CSS em classes da própria UI via Tailwind (`transition-colors`). **Porquê:** A entrega priorizou um layout estático, responsivo e limpo (Mobile-first). A funcionalidade `<TransitionGroup>` nativa do Vue foi deixada como possível melhoria futura para priorizarmos o código sólido do CRUD de tarefas.
