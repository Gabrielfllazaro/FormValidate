# Formulário de Cadastro e Validação — PHP

Projeto desenvolvido para praticar conceitos fundamentais de desenvolvimento web utilizando **PHP, HTML e CSS**. A aplicação apresenta um formulário de cadastro, recebe os dados informados pelo usuário e realiza uma validação no servidor antes de exibir o resultado.

## 🖥️ Demonstração

### Tela do formulário

Interface para preenchimento dos dados do usuário, incluindo nome, e-mail, senha e confirmação de senha.

![Tela do formulário](assets/formulario.png)

### Tela de resultado

Após o envio, o sistema apresenta uma mensagem indicando se os dados foram validados ou se ocorreu algum erro.

![Tela de resultado](assets/resultado.png)

## 🚀 Funcionalidades

- Formulário para preenchimento de nome e e-mail.
- Campos de senha e confirmação de senha.
- Envio de informações para processamento em PHP.
- Validação dos dados informados.
- Comparação entre as senhas digitadas.
- Exibição de mensagens de sucesso ou erro.
- Apresentação dos dados validados em uma tabela.
- Botão para retornar ao formulário.

## 🛠️ Tecnologias utilizadas

| Tecnologia | Aplicação |
|---|---|
| HTML5 | Estruturação das páginas |
| CSS3 | Estilização e responsividade |
| PHP | Processamento e validação dos dados |

## 📂 Estrutura do projeto

```text
FormValidate-main/
│
├── forms.php
├── forms.css
│
├── teste.php
├── teste.css
│
└── assets/
    ├── formulario.png
    └── resultado.png
```

## ⚙️ Como executar o projeto

Para executar a aplicação, é necessário ter um ambiente com suporte ao PHP.

**1. Instale um ambiente PHP**

Uma opção é utilizar o [XAMPP](https://www.apachefriends.org/).

**2. Coloque os arquivos na pasta do servidor**

Copie a pasta do projeto para:

```text
C:\xampp\htdocs\FormValidate-main
```

**3. Inicie o servidor**

Abra o painel do XAMPP e inicie o Apache.

**4. Acesse no navegador**

```text
http://localhost/FormValidate-main/forms.php
```

## 📚 Conceitos praticados

Durante o desenvolvimento deste projeto, foram trabalhados conceitos importantes:

- Estruturação de formulários HTML.
- Utilização de campos `input` e seus diferentes tipos.
- Integração entre HTML e PHP.
- Recebimento de dados por meio de variáveis superglobais.
- Operadores de comparação.
- Estruturas condicionais (`if` e `else`).
- Operador de coalescência nula (`??`).
- Exibição dinâmica de informações com PHP.
- Utilização de `htmlspecialchars()` para tratar dados exibidos na página.
- Organização de arquivos CSS e PHP.

## 🎯 Objetivo do projeto

Este projeto foi desenvolvido com o objetivo de fortalecer meus conhecimentos em desenvolvimento web, especialmente na integração entre PHP, HTML e CSS.

Também representa uma etapa prática do meu aprendizado em programação, permitindo aplicar conceitos de lógica, validação de informações e construção de interfaces.

---

**Desenvolvido por Gabriel Felipe.**
