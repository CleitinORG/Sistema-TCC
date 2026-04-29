# 🎓 Sistema de Gerenciamento de TCC

Sistema web desenvolvido para gerenciamento de Trabalhos de Conclusão de Curso (TCC), permitindo o controle de alunos, bancas e trabalhos acadêmicos.

## 📌 Sobre o projeto

O sistema tem como objetivo organizar e facilitar o processo de gerenciamento de TCCs em instituições de ensino, centralizando informações e melhorando o acompanhamento dos trabalhos.

## 🚀 Funcionalidades

* Cadastro de TCCs
* Cadastro de bancas avaliadoras
* Listagem e visualização de trabalhos
* Geração de PDF dos TCCs
* Sistema de login e controle de sessão
* Interface web intuitiva

## 🛠 Tecnologias utilizadas

* PHP (Laravel)
* SQLite / MySQL
* Bootstrap
* HTML/CSS
* Blade (template engine do Laravel)

## 🗄 Estrutura do sistema

### Entidades principais:

* **Usuário**: autenticação e acesso ao sistema
* **TCC**: título, descrição, autor
* **Banca**: avaliadores do trabalho

## 📷 Demonstração

*(adicione prints aqui — tela de login, listagem e criação de TCC)*

## ▶️ Como executar o projeto

1. Clone o repositório:

```bash id="r1pzxf"
git clone https://github.com/seu-usuario/sistema-tcc-laravel.git
```

2. Acesse a pasta do projeto:

```bash id="2bks86"
cd sistema-tcc-laravel
```

3. Instale as dependências:

```bash id="q6kw8p"
composer install
```

4. Configure o ambiente:

* Copie o arquivo `.env.example` para `.env`
* Configure o banco de dados (SQLite ou MySQL)

5. Gere a chave da aplicação:

```bash id="3xrm59"
php artisan key:generate
```

6. Execute as migrations:

```bash id="o9r3ym"
php artisan migrate
```

7. Inicie o servidor:

```bash id="6u3i5q"
php artisan serve
```

8. Acesse no navegador:

```bash id="0drnjs"
http://localhost:8000
```

## 🎯 Objetivo

Projeto desenvolvido com fins acadêmicos para prática de desenvolvimento web utilizando Laravel e organização de sistemas reais.

## 👨‍💻 Autor

Claitom Rodrigues
🎓 Estudante de Análise e Desenvolvimento de Sistemas
💻 Técnico em Manutenção e Suporte em Informática
