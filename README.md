# Sistema de Gestão de Turmas — REDE EIFFEL

Sistema web desenvolvido em **Laravel** para a gestão de alunos, turmas e professores.

O sistema permite gerir os principais dados escolares, controlar o acesso administrativo e apresentar informações gerais através de um Dashboard.

Este README apresenta as funcionalidades, tecnologias, estrutura e os procedimentos necessários para instalar e executar o projecto noutra máquina Windows.

> **Ambiente recomendado:** Windows + Laragon + MySQL + PHP + Composer + Node.js/npm.

---

# 1. Funcionalidades

## Autenticação

- Login;
- Logout;
- Registo de utilizadores;
- Gestão do perfil;
- Alteração da palavra-passe;
- Protecção das áreas administrativas;
- Controlo de acesso através de `role`.

## Gestão de alunos

- Criar alunos;
- Listar alunos;
- Pesquisar alunos;
- Visualizar alunos;
- Editar alunos;
- Eliminar alunos;
- Associar alunos a turmas;
- Validar o número de processo;
- Validar o endereço de email.

## Gestão de turmas

- Criar turmas;
- Listar turmas;
- Visualizar turmas;
- Editar turmas;
- Eliminar turmas;
- Associar professores;
- Registar classe/curso;
- Registar ano lectivo.

## Gestão de professores

- Criar professores;
- Listar professores;
- Visualizar professores;
- Editar professores;
- Eliminar professores;
- Registar disciplina leccionada.

## Dashboard

O Dashboard apresenta:

- Total de alunos;
- Total de turmas;
- Total de professores.

---

# 2. Tecnologias utilizadas

| Tecnologia | Utilização |
|---|---|
| Laravel | Framework principal |
| PHP | Linguagem de programação |
| MySQL | Sistema de gestão de base de dados |
| Blade | Motor de templates |
| Laravel Breeze | Autenticação |
| Tailwind CSS | Interface |
| Alpine.js | Interacções frontend |
| Vite | Compilação dos assets |
| Eloquent ORM | Acesso à base de dados |
| Composer | Gestão das dependências PHP |
| Node.js / npm | Gestão das dependências frontend |
| Laragon | Ambiente de desenvolvimento local |

---

# 3. Requisitos

Para executar o projecto, a máquina deve possuir:

- Windows;
- Laragon;
- PHP;
- Composer;
- MySQL;
- Node.js;
- npm.

O Laragon é utilizado para disponibilizar o ambiente local de desenvolvimento, incluindo PHP e MySQL.

---

# 4. Instalação noutra máquina

## 4.1. Instalar o ambiente

Instale:

- Laragon;
- Composer;
- Node.js.

Depois abra o Laragon e inicie o **MySQL**.

Confirme as versões no terminal:

```bash
php -v
composer --version
node -v
npm -v


4.2. Copiar o projecto

Coloque a pasta do projecto dentro de:

C:\laragon\www\

Exemplo:

C:\laragon\www\Sistema-de-Gestao-de-Turma

Entre na pasta:

cd C:\laragon\www\Sistema-de-Gestao-de-Turma
5. Instalar as dependências
Dependências PHP

Execute:

composer install

Este comando instala as dependências definidas no:

composer.json
Dependências JavaScript

Execute:

npm install

Este comando instala as dependências definidas no:

package.json
6. Configurar o .env

Na raiz do projecto deve existir o ficheiro:

.env

Caso exista apenas o ficheiro .env.example, execute:

copy .env.example .env

Depois abra o .env e configure a base de dados:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_gestao_turma
DB_USERNAME=root
DB_PASSWORD=
Base de dados

O projecto utiliza:

sistema_gestao_turma
Utilizador MySQL

No ambiente de desenvolvimento é utilizado:

root

Caso o MySQL da nova máquina tenha uma palavra-passe configurada, coloque-a em:

DB_PASSWORD=

Exemplo:

DB_PASSWORD=minha_password
7. Gerar a chave da aplicação

Execute:

php artisan key:generate

O Laravel irá gerar automaticamente o valor de:

APP_KEY=

Depois execute:

php artisan optimize:clear
8. Criar a base de dados

Crie uma base de dados MySQL com o nome:

sistema_gestao_turma

A base de dados pode ser criada através do Laragon/HeidiSQL.

Depois execute:

php artisan migrate

As migrations irão criar a estrutura necessária para o sistema.

9. Criar o administrador

O projecto possui um DatabaseSeeder configurado para criar o utilizador administrador.

Depois de executar as migrations, execute:

php artisan db:seed

O Seeder irá criar o administrador configurado no projecto.

email => admin@redeeiffel.ao
password => Admin123456

O administrador deve possuir:

role = admin

O acesso às áreas administrativas é protegido pelo middleware:

admin
10. Compilar os assets

Execute:

npm run build

Este comando compila os ficheiros frontend utilizados pela aplicação.

Durante o desenvolvimento pode ser utilizado:

npm run dev
11. Executar a aplicação

Dentro da pasta do projecto execute:

php artisan serve

A aplicação ficará normalmente disponível em:

http://127.0.0.1:8000

Abra o endereço no navegador.

12. Autenticação e autorização

A autenticação utiliza o Laravel Breeze.

O sistema inclui:

Login;
Logout;
Gestão do perfil;
Alteração da palavra-passe;
Protecção das áreas autenticadas.

O sistema possui um middleware administrativo:

app/Http/Middleware/AdminMiddleware.php

As áreas administrativas utilizam:

auth
verified
admin

O utilizador deve possuir:

role = admin

Caso contrário, o acesso é recusado.

13. Gestão de professores

O módulo de professores utiliza:

app/Models/Professor.php
app/Http/Controllers/ProfessorController.php
resources/views/professores/

As principais páginas são:

index.blade.php
create.blade.php
show.blade.php
edit.blade.php
Campos

A tabela professores possui:

Campo	Descrição
id	Identificador
nome	Nome do professor
email	Email
telefone	Contacto telefónico
disciplina	Disciplina leccionada
created_at	Data de criação
updated_at	Data de actualização

O Model utiliza:

protected $table = 'professores';
14. Gestão de turmas

O módulo de turmas utiliza:

app/Models/Turma.php
app/Http/Controllers/TurmaController.php
resources/views/turmas/
Campos

A tabela turmas possui:

Campo	Descrição
id	Identificador
nome	Nome da turma
classe_curso	Classe ou curso
ano_letivo	Ano lectivo
professor_id	Professor associado
created_at	Data de criação
updated_at	Data de actualização
15. Gestão de alunos

O módulo de alunos utiliza:

app/Models/Aluno.php
app/Http/Controllers/AlunoController.php
resources/views/alunos/
Campos

A tabela alunos possui:

Campo	Descrição
id	Identificador
nome	Nome do aluno
numero_processo	Número de processo
data_nascimento	Data de nascimento
genero	Género
telefone	Contacto telefónico
email	Email
turma_id	Turma associada
created_at	Data de criação
updated_at	Data de actualização

A pesquisa de alunos pode ser realizada por:

Nome;
Número de processo.
16. Relacionamentos Eloquent

O sistema utiliza relacionamentos do Laravel/Eloquent.

Professor 1 ───── N Turma

Turma    1 ───── N Aluno
Professor

Um professor possui muitas turmas:

public function turmas()
{
    return $this->hasMany(Turma::class);
}
Turma

Uma turma pertence a um professor:

public function professor()
{
    return $this->belongsTo(Professor::class);
}

Uma turma possui muitos alunos:

public function alunos()
{
    return $this->hasMany(Aluno::class);
}
Aluno

Um aluno pertence a uma turma:

public function turma()
{
    return $this->belongsTo(Turma::class);
}
17. Base de dados

O projecto utiliza:

MySQL

através do:

Laravel Eloquent ORM

A estrutura da base de dados é criada através das migrations.

Principais tabelas:

users
cache
jobs
migrations
professores
turmas
alunos

Para verificar o estado das migrations:

php artisan migrate:status

Para executar migrations:

php artisan migrate
18. Rotas principais
Professores
GET       /professores
POST      /professores
GET       /professores/create
GET       /professores/{professor}
PUT/PATCH /professores/{professor}
DELETE    /professores/{professor}
GET       /professores/{professor}/edit
Turmas
GET       /turmas
POST      /turmas
GET       /turmas/create
GET       /turmas/{turma}
PUT/PATCH /turmas/{turma}
DELETE    /turmas/{turma}
GET       /turmas/{turma}/edit
Alunos
GET       /alunos
POST      /alunos
GET       /alunos/create
GET       /alunos/{aluno}
PUT/PATCH /alunos/{aluno}
DELETE    /alunos/{aluno}
GET       /alunos/{aluno}/edit

As áreas administrativas estão protegidas por autenticação e autorização.

19. Responsividade

A interface foi desenvolvida com Tailwind CSS e adapta-se a diferentes tamanhos de ecrã.

O sistema pode ser utilizado em:

Computadores;
Tablets;
Smartphones.

As tabelas utilizam deslocamento horizontal em ecrãs pequenos para manter a estrutura dos dados.

20. Estrutura principal do projecto
Sistema-de-Gestao-de-Turma/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   │
│   └── Models/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   ├── web.php
│   └── auth.php
│
├── storage/
│
├── tests/
│
├── .env
├── .env.example
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── vite.config.js

21. Comandos úteis
Ver versão do Laravel
php artisan --version

Ver versão do PHP
php -v

Ver rotas
php artisan route:list

Ver rotas dos professores
php artisan route:list --path=professores

Ver estado das migrations
php artisan migrate:status

Executar migrations
php artisan migrate

Executar o DatabaseSeeder
php artisan db:seed

Abrir o Tinker
php artisan tinker

Limpar cache
php artisan optimize:clear

Compilar frontend
npm run build

Desenvolvimento frontend
npm run dev

Iniciar servidor
php artisan serve

22. Resolução de problemas
Erro: No application encryption key has been specified

Execute:

php artisan key:generate
Erro: Unknown database 'sistema_gestao_turma'

Confirme se a base de dados existe:

sistema_gestao_turma

Confirme também se o MySQL está em execução.

Erro: Connection refused

Verifique no .env:

DB_HOST=127.0.0.1
DB_PORT=3306
DB_USERNAME=root
DB_PASSWORD=

Confirme também se o MySQL está iniciado.

Erro: Table doesn't exist

Verifique:

php artisan migrate:status

Depois execute:

php artisan migrate
Alterações no .env não são reconhecidas

Execute:

php artisan optimize:clear
Problemas com dependências PHP

Execute:

composer install
Problemas com frontend

Execute:

npm install
npm run build
23. Desenvolvimento



Terminal 1
php artisan serve


O Vite irá recompilar os assets enquanto o projecto estiver em desenvolvimento.

24. Estrutura recomendada para entrega

As dependências podem ser reconstruídas com:

composer install
npm install

O ficheiro .env deve ser criado e configurado na máquina de destino.

25. Segurança

O ficheiro:

.env

contém configurações específicas da máquina e informações potencialmente sensíveis.

Não deve ser publicado num repositório público.

Deve ser utilizado:

.env.example

para indicar as configurações necessárias.

Não devem ser publicados:

Passwords reais;
Credenciais da base de dados;
Tokens;
Chaves privadas;
APP_KEY de produção.
26. Instalação rápida

Para uma máquina que já tenha Laragon, PHP, Composer, MySQL e Node.js instalados:

cd C:\laragon\www\Sistema-de-Gestao-de-Turma

composer install

npm install

copy .env.example .env

php artisan key:generate

php artisan optimize:clear

php artisan migrate

php artisan db:seed

npm run build

php artisan serve

Depois abra no navegador:

http://127.0.0.1:8000
27. Checklist de instalação

Antes de utilizar o sistema, confirme:

 Laragon instalado;
 MySQL iniciado;
 PHP disponível;
 Composer instalado;
 Node.js instalado;
 npm disponível;
 Projecto colocado em C:\laragon\www\;
 .env criado;
 Base de dados configurada;
 composer install executado;
 npm install executado;
 php artisan key:generate executado;
 php artisan migrate executado;
 php artisan db:seed executado;
 npm run build executado;
 Login testado;
 Logout testado;
 Dashboard testado;
 Professores testados;
 Turmas testadas;
 Alunos testados.
28. Estado do projecto

O Sistema de Gestão de Turmas — REDE EIFFEL encontra-se concluído e funcional.

Funcionalidades implementadas
Laravel configurado;
MySQL configurado;
Laravel Breeze;
Login;
Logout;
Registo de utilizadores;
Gestão do perfil;
Alteração da palavra-passe;
Sistema de roles;
Middleware de administrador;
Dashboard;
CRUD completo de alunos;
CRUD completo de turmas;
CRUD completo de professores;
Pesquisa de alunos;
Associação de alunos às turmas;
Associação de professores às turmas;
Validação de dados;
Validação de email;
Validação do número de processo;
Relacionamentos Eloquent;
Blade;
Tailwind CSS;
Alpine.js;
Vite;
Interface responsiva;
DatabaseSeeder para criação do administrador.

O sistema está preparado para instalação e execução noutra máquina através das instruções apresentadas neste README.

29. Autor

Vadilson Paulino

Sistema desenvolvido para fins académicos.

Licença

Este projecto foi desenvolvido para fins académicos e de demonstração.