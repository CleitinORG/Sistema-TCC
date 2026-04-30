# 🎓 DarkFlow TCC 

![Laravel](https://img.shields.io/badge/Laravel-Framework-red)
![PHP](https://img.shields.io/badge/PHP-Backend-blue)
![FullStack](https://img.shields.io/badge/FullStack-Project-green)

Sistema web desenvolvido em Laravel para gerenciamento de Trabalhos de Conclusão de Curso, com cadastro de TCCs, bancas avaliadoras, autenticação de usuários e geração de PDF.

---

## 🧠 Projeto Full Stack

Este sistema foi desenvolvido aplicando conceitos de desenvolvimento full stack, integrando frontend responsivo com backend estruturado em Laravel e banco de dados relacional.

---

## 📸 Demonstração do sistema

### 🏠 Tela inicial  
Página inicial do sistema com acesso rápido às funcionalidades principais.  
![Tela inicial](imagens/home.png)

### 🔐 Login  
Sistema de autenticação de usuários com validação de credenciais.  
![Login](imagens/login.png)

### 🧾 Cadastro de conta  
Criação de novos usuários para acesso ao sistema.  
![Criar conta](imagens/criar-conta.png)

### 📚 Lista de TCCs  
Visualização dos trabalhos cadastrados no sistema.  
![Lista de TCCs](imagens/tcc.png)

### ➕ Cadastro de TCC  
Formulário para inserção de novos trabalhos acadêmicos.  
![Cadastrar TCC](imagens/cadastrar-tcc.png)

### 👩‍🏫 Lista de Bancas  
Listagem das bancas avaliadoras cadastradas.  
![Lista de Bancas](imagens/banca.png)

### ➕ Cadastro de Banca  
Cadastro de novas bancas avaliadoras.  
![Nova Banca](imagens/nova-banca.png)

---

## 📌 Sobre o projeto

O **DarkFlow TCC** tem como objetivo facilitar o controle e a organização de Trabalhos de Conclusão de Curso em ambiente acadêmico.

A aplicação permite cadastrar trabalhos, registrar bancas avaliadoras, visualizar informações cadastradas e gerar documentos em PDF, centralizando o gerenciamento em uma interface moderna no padrão dark, focada em usabilidade e organização de informações.

---

## 🚀 Funcionalidades

- Cadastro e login de usuários
- Controle de sessão
- Cadastro, listagem, edição e exclusão de TCCs
- Cadastro, listagem, edição e exclusão de bancas
- Associação de TCCs com bancas avaliadoras
- Upload de arquivo do TCC
- Geração de PDF
- Interface responsiva com Bootstrap

---

## 🛠 Tecnologias utilizadas

- PHP
- Laravel
- Blade
- SQLite / MySQL
- HTML5
- CSS3
- Bootstrap
- Git e GitHub

---

## 🗄 Entidades principais

- **Usuário:** responsável pelo acesso ao sistema
- **TCC:** armazena dados do trabalho acadêmico
- **Banca:** registra os avaliadores relacionados aos TCCs

---

## ⚙️ Destaques técnicos

- Sistema de autenticação com hash de senha (bcrypt)
- CRUD completo de TCCs e bancas
- Geração de PDF dos trabalhos
- Controle de sessão de usuários
- Integração com banco de dados SQLite/MySQL

---

## ▶️ Como executar o projeto

```bash
git clone https://github.com/claitomrodrigues/sistema-tcc-laravel.git
cd sistema-tcc-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
