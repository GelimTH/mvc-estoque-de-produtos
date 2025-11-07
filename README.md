# 📦 Sistema de Gestão de Produtos (Inventário e PDV)

Este é um projeto simples desenvolvido em PHP com o padrão arquitetural **MVC (Model-View-Controller)** para gerenciar o cadastro, inventário e ponto de venda (PDV) de produtos.

## ✨ Visão Geral do Projeto

O objetivo principal deste sistema é demonstrar a aplicação de boas práticas de desenvolvimento em PHP, separando claramente as responsabilidades de cada componente:

* **Model:** Lida com a persistência de dados (SQLite).
* **View:** Responsável pela interface do usuário (HTML e Bootstrap).
* **Controller:** Processa as requisições, interage com o Model e carrega a View correta.

### Tecnologias Utilizadas

* **Linguagem:** PHP 8+
* **Banco de Dados:** SQLite (utilizando PDO)
* **Estilização:** Bootstrap 5.3
* **Padrão:** MVC (Model-View-Controller)

## 🚀 Como Iniciar o Projeto

Siga estas etapas para configurar e rodar o projeto localmente:

### Pré-requisitos

Você precisará de um ambiente de servidor local que suporte PHP 8+. Recomendamos:

* **XAMPP, WAMP, MAMP** ou qualquer servidor web com PHP.

### Instalação

1.  **Clone o Repositório** (ou baixe os arquivos):
    ```bash
    git clone [URL_DO_SEU_REPOSITORIO] produto
    ```
2.  **Mova para o Servidor:** Mova a pasta `produto` para o diretório raiz do seu servidor local (`htdocs` no XAMPP, `www` no WAMP).
3.  **Permissões:** Certifique-se de que o servidor web tenha permissões de escrita nas pastas:
    * `produto/data/` (Para criar o arquivo `.sqlite`).
    * `produto/public/imagens/` (Para salvar as imagens de upload).

### Acessando a Aplicação

A aplicação usa o `public/index.php` como **Front Controller**. Portanto, acesse sempre a partir dele:

http://localhost/produto/public/index.php


(Ajuste o `localhost/produto` conforme a sua configuração local)

---

## 🔑 Funcionalidades Principais

| Módulo | Ação | Descrição |
| :--- | :--- | :--- |
| **Cadastro** | `action=cadastro` | Formulário para inserir novos produtos no inventário. |
| **Visualizar** | `action=visualizar` | Exibe a lista completa de produtos e seus detalhes de estoque. |
| **Editar** | `action=editar&id={id}` | Carrega o formulário para modificar dados de um produto específico. |
| **PDV (Ponto de Venda)** | `action=pdv` | Interface de busca rápida para **Vender** ou **Excluir** produtos. |

## 🤝 Contribuição

Sinta-se à vontade para sugerir melhorias, como:

* Adicionar validação de formulário mais robusta no lado do servidor.
* Implementar um sistema de autenticação de usuário (login).
* Mudar a conexão de SQLite para MySQL.
