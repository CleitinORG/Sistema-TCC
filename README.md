# 🎓 DarkFlow TCC

Sistema web desenvolvido em Laravel para gerenciamento de Trabalhos de Conclusão de Curso, com cadastro de TCCs, bancas avaliadoras, autenticação de usuários e geração de PDF.

---

## 📸 Demonstração do sistema

### 🏠 Tela inicial
![Tela inicial](imagens/home.png)

### 🔐 Login
![Login](imagens/login.png)

### 🧾 Cadastro de conta
![Criar conta](imagens/criar-conta.png)

### 📚 Lista de TCCs
![Lista de TCCs](imagens/tcc.png)

### ➕ Cadastro de TCC
![Cadastrar TCC](imagens/cadastrar-tcc.png)

### 👩‍🏫 Lista de Bancas
![Lista de Bancas](imagens/banca.png)

### ➕ Cadastro de Banca
![Nova Banca](imagens/nova-banca.png)

---

## 📌 Sobre o projeto

O **DarkFlow TCC** tem como objetivo facilitar o controle e a organização de Trabalhos de Conclusão de Curso em ambiente acadêmico.

A aplicação permite cadastrar trabalhos, registrar bancas avaliadoras, visualizar informações cadastradas e gerar documentos em PDF, centralizando o gerenciamento em uma interface simples, escura e intuitiva.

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

## ▶️ Como executar o projeto

```bash
git clone https://github.com/claitomrodrigues/sistema-tcc-laravel.git
cd sistema-tcc-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
