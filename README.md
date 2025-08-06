<<<<<<< HEAD
# cellar_vinhos_teste
Teste para vaga FullStack
=======
# 🧪 Teste Técnico – Desenvolvedor(a) Sênior PHP/Laravel

## 📝 Descrição

Este teste tem como objetivo avaliar seus conhecimentos em desenvolvimento web full stack, com foco em **Laravel** no backend e **JS/jQuery ou Livewire, ou qualquer framework/biblioteca de Frontend**.

Você deverá criar uma aplicação de **Gestão de Chamados**, com funcionalidades de CRUD e filtragem. O sistema pode ser simples, mas deve seguir boas práticas, arquitetura limpa e integração adequada entre frontend e backend.

---

## 🔧 Funcionalidades Requeridas

### 🎯 Backend – Laravel
- Cadastro de **Categorias**
  - Campos: `id`, `name`, `created_at`, `created_by`
- Cadastro de **Chamados**
  - Campos: `id`, `title`, `description`, `status` (`aberto`, `em progresso`, `resolvido`), `category_id`, `created_at`, `created_by`

### 📌 Regras de negócio
- Chamado deve obrigatoriamente ter uma categoria associada
- Status padrão ao criar deve ser `aberto`
- Deletar categoria **só é permitido** se não houver chamados associados

### 🧩 Endpoints API (REST)
| Método | Rota                       | Descrição                        |
|--------|----------------------------|----------------------------------|
| GET    | /api/categories            | Listar categorias                |
| POST   | /api/categories            | Criar categoria                  |
| PUT    | /api/categories/{id}       | Atualizar categoria              |
| DELETE | /api/categories/{id}       | Deletar categoria                |
| GET    | /api/tickets               | Listar chamados (com filtros)    |
| POST   | /api/tickets               | Criar chamado                    |
| PUT    | /api/tickets/{id}          | Atualizar chamado                |
| DELETE | /api/tickets/{id}          | Deletar chamado                  |

---

## 🎨 Frontend (2 opções)

Você pode escolher entre:

### ✅ Blade + jQuery
- Formulário de cadastro de chamados
- Listagem com filtros por status e categoria (AJAX)
- Modal para edição dos chamados

### ✅ Frameworks/Bibliotecas de Frontend ou Livewire/Alpine.js
- SPA simples
- Listagem com filtros reativos
- Formulário de criação e edição com modais

---

## 🧪 Testes

- Inclua pelo menos:
  - 1 teste unitário
  - 1 teste de integração

Use **PHPUnit** ou **Pest**.

---

## 🛠️ Tecnologias Esperadas

- Laravel 10+
- Migrations e Seeders
- Eloquent ORM
- Form Requests para validação
- Bootstrap (opcional)
- Git para versionamento

---

## Observações finais

- Obrigatório: Você terá que utilizar o Design System deste repositório para criar o projeto. Clone-o e adeque-o de acordo com seu projeto Laravel. Por que que colocamos um ponto tão importante no final do readme? Para saber quem realmente leu todas as instruções.
- Você terá total **liberdade para utilizar** qualquer tipo de inteligência artificial para te ajudar a criar este projeto. 
- **Não é esperada** a utilização de IA como parte da ferramenta, mas, se tiver, será levada em consideração a forma que foi utilizada (se está bem estruturada, se está de acordo com regras e conceitos modernos de IA, etc).


###




## Passo a passo para rodar o projeto
Clone o projeto
```sh
git clone https://github.com/nickroger/cellar_vinhos_teste.git cellar_vinhos_teste
```
```sh
cd cellar_vinhos_teste/
```


Crie o Arquivo .env
```sh
cp .env.example .env
```


Atualize essas variáveis de ambiente no arquivo .env
```dosini
APP_NAME="Cellar Vinhos - FullStack Laravel Agosto/2025"
APP_KEY=base64:AWfmXZ3/0F+K+f52gNEhQ98YPklcmNRqXsqxmHp2bF0=
APP_DEBUG=true
APP_URL=http://localhost:8989

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=username
DB_PASSWORD=userpass

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

L5_SWAGGER_GENERATE_ALWAYS=true
L5_SWAGGER_CONST_HOST=http://localhost:8989/api

```


Suba os containers do projeto
```sh
docker-compose up -d
```


Acesse o container
```sh
docker-compose exec app bash
```


Instale as dependências do projeto
```sh
composer install
```


Gere a key do projeto Laravel
```sh
php artisan key:generate
```
Gerar o banco de dados
```sh
php artisan migrate
```

Ativar Plugin datatable
```sh
php artisan adminlte:plugins install --plugin=datatablesPlugins
```
Ativar Plugin datatable
```sh
php artisan adminlte:plugins install --plugin=datatables
```
Ativar Plugin inputmask
```sh
php artisan adminlte:plugins install --plugin=inputmask
```

Ativar Plugin Bootstrap
```sh
php artisan adminlte:plugins install --plugin=tempusdominusBootstrap4
```


Rodar testes, 3 métodos:

Método 1:
```sh
php artisan test 
```
Método 2:
```sh
composer run test
```
Método 3:
```sh
./vendor/bin/pest
```

Acesse o projeto
[http://localhost:8989](http://localhost:8989)

Acessar documentação API
[http://localhost:8989/api/documentation](http://localhost:8989/api/documentation)
>>>>>>> e9ce9ca (start)
