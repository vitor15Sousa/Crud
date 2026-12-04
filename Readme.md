# Sistema de Gestão - Academia (CRUD PHP + PDO)

Aplicação web desenvolvida para a disciplina do professor Orlando, implementando todas as operações de um *CRUD* (Create, Read, Update e Delete) para gerenciamento de alunos de academia, com cálculo automático de IMC e interface estilizada.

## Funcionalidades
- *Cadastrar Aluno (Create):* Registro de nome completo, idade, peso (kg), altura (m) e objetivo.
- *Listar Alunos e IMC (Read):* Exibição em tabela com cálculo automático do *IMC* (peso / altura²) via SQL.
- *Editar Cadastro (Update):* Preenchimento automático do formulário ao clicar em Alterar para atualizar os dados do aluno.
- *Excluir Registro (Delete):* Remoção do aluno do banco de dados com caixa de confirmação.
- *Tratamento de Dados:* Conversão automática de vírgula para ponto em peso e altura (str_replace) e proteção contra divisão por zero (NULLIF).

## Tecnologias Utilizadas
- *PHP* (utilizando *PDO* com Prepared Statements para segurança contra SQL Injection)
- *MySQL* (banco de dados crud, tabela Academia)
- *HTML5 e CSS3* (layout responsivo com cartões, badges e alertas visuais)
- *XAMPP* (servidor local Apache + MySQL)

## Como Executar o Projeto
1. Inicie os serviços *Apache* e *MySQL* no painel do *XAMPP*.
2. Coloque a pasta do projeto em C:\xampp\htdocs\Crud\.
3. Abra o *phpMyAdmin* (http://localhost/phpmyadmin), crie o banco de dados chamado crud e importe o arquivo banco.sql.
4. Acesse no navegador: http://localhost/Crud/.
5.