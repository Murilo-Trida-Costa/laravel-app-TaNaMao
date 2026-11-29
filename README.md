<div align="center">

# 🖐️ Tá na Mão

### **_"Tá na mão é melhor que Teams!"_**

Uma aplicação web para organizar, guardar e compartilhar materiais em um só lugar.

<br>

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-7-646CFF?logo=vite&logoColor=white)
![Licença](https://img.shields.io/badge/licen%C3%A7a-MIT-green)

<br>

</div>

---

## 🎯 Sobre o projeto

O **Tá na Mão** é uma aplicação web construída em **Laravel** pensada para ser um ponto central de materiais de estudo e trabalho. Em vez de perder arquivos em conversas, e-mails ou plataformas de reunião, o usuário pode **cadastrar seus materiais**, acompanhar uma **lista organizada** e gerenciar tudo por uma interface simples e responsiva.

O projeto nasceu no contexto da disciplina de **Programação Web III (PWIII)** e combina o aprendizado de conceitos fundamentais de desenvolvimento web com uma aplicação prática: cadastro de usuários, autenticação de formulários, persistência de dados e operações de **CRUD** (criar, listar, editar e excluir).

> 💡 **Ideia central:** *"Um lugar para tudo o que você precisa ter na mão."*

Os dados da aplicação são armazenados em um banco **MySQL**, com a estrutura das tabelas gerenciada por migrations e o acesso feito através do Eloquent ORM.

---

## ✨ Funcionalidades

| Recurso | O que faz |
| :--- | :--- |
| 👤 **Cadastro de usuários** | Formulário de criação de conta com validação de nome, e-mail único e senha confirmada. |
| 📚 **Cadastro de materiais** | Inserção de materiais com nome, descrição e link do arquivo. |
| 📋 **Listagem** | Tabela com todos os materiais cadastrados e acesso rápido ao link de download. |
| ✏️ **Edição** | Alteração dos dados de um material diretamente pela tela de formulário. |
| 🗑️ **Exclusão** | Remoção de materiais com confirmação via modal antes de apagar. |
| 🛡️ **Segurança básica** | Proteção CSRF nos formulários e validação dos dados no servidor. |
| 🎨 **Interface responsiva** | Layout montado com Bootstrap, com cartões, tabelas e modais. |

---

## 🧱 Arquitetura e padrões

O projeto segue o padrão **MVC (Model–View–Controller)** do Laravel, mantendo as responsabilidades bem separadas:

- **Models** — representam as entidades e conversam com o banco via **Eloquent ORM**.
- **Controllers** — recebem as requisições, validam os dados e coordenam as respostas.
- **Views** — telas em **Blade**, organizadas a partir de um layout principal com `@yield`.
- **Routes** — definem os caminhos da aplicação e conectam as URLs aos controllers.
- **Migrations** — versionam a estrutura do banco de dados de forma declarativa.

Toda a comunicação com o banco é feita pelo Eloquent, e as telas utilizam o layout compartilhado para manter identidade visual consistente em toda a aplicação.

---

## 🗃️ Modelo de dados

```text
┌──────────────┐       1 : N       ┌──────────────┐
│    users     │ ─────────────────▶ │  materials   │
├──────────────┤                    ├──────────────┤
│ id           │                    │ id           │
│ name         │                    │ name         │
│ email        │                    │ description  │
│ password     │                    │ file_url     │
│ timestamps   │                    │ user_id (FK) │
└──────────────┘                    │ timestamps   │
                                    └──────────────┘
```

Cada material pertence a um usuário (`user_id`), criando uma relação direta entre quem cadastra e o que foi cadastrado. A tabela de materiais é criada por migration, com chave estrangeira referenciando a tabela de usuários.

---

## 🧭 Mapa de rotas

| Método | Rota | Finalidade |
| :---: | :--- | :--- |
| `GET` | `/` | Página inicial, com formulário de nome |
| `POST` | `/` | Recebe o nome enviado pelo formulário |
| `GET` | `/sobre` | Página "Sobre" |
| `GET` | `/sign-in` | Tela de criação de conta |
| `POST` | `/sign-in` | Cadastra um novo usuário |
| `GET` | `/materials/new` | Formulário de novo material |
| `POST` | `/materials/new` | Salva o material |
| `GET` | `/materials/table` | Lista os materiais |
| `GET` | `/materials/edit/{id}` | Formulário de edição do material |
| `PUT` | `/materials/edit/{id}` | Atualiza o material |
| `DELETE` | `/materials/delete/{id}` | Exclui o material |

---

## 🛠️ Stack tecnológica

<div align="center">

| Camada | Tecnologia |
| :--- | :--- |
| **Backend** | PHP 8.2 · Laravel 12 |
| **Banco de dados** | MySQL · Migrations · Eloquent ORM |
| **Frontend** | Blade · Bootstrap 5 · HTML · JavaScript |
| **Build** | Vite 7 · Tailwind CSS 4 |
| **Testes e qualidade** | Pest · PHPUnit · Laravel Pint |
| **Ambiente** | Laravel Sail · Pail · Tinker |

</div>

---

## 🎓 Propósito educacional

Mais do que uma aplicação pronta, o **Tá na Mão** é um projeto de estudo. Cada parte foi escrita para exercitar conceitos reais de desenvolvimento web:

- Estruturação de rotas e controllers no Laravel;
- Criação de migrations e relacionamentos no banco;
- Validação de formulários com mensagens em português;
- Renderização de telas com Blade e herança de layout;
- Boas práticas de organização em MVC;
- Manipulação de dados com Eloquent e requisições HTTP.

É um espaço para experimentar, errar, refatorar e evoluir — um laboratório de aprendizagem que também resulta em algo útil. 🚀

---

## 📂 Estrutura em resumo

```text
ta-na-mao/
├── app/
│   ├── Http/Controllers/   # UserController, MaterialController
│   └── Models/             # User, Material
├── database/
│   ├── migrations/         # Estrutura das tabelas
│   ├── factories/          # Fábricas de dados de teste
│   └── seeders/            # Popularização do banco
├── resources/views/
│   ├── Auth/               # Telas de conta
│   ├── materials/          # Formulário e tabela de materiais
│   ├── layout.blade.php    # Layout principal
│   └── ...                 # Outras páginas
├── routes/web.php          # Definição das rotas
└── config/                 # Configurações da aplicação
```

---

<div align="center">

Feito com ☕, código e curiosidade — para ter tudo **tá na mão**.

<br>

<sub>Projeto acadêmico · Programação Web III · Licença MIT</sub>

</div>
