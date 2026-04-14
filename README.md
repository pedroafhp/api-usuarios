# ?? API de Gerenciamento de Produtos

Esta é uma API RESTful desenvolvida em **Laravel 11** para um sistema de agendamento/estoque. O projeto foca em fornecer uma estrutura sólida para o gerenciamento de produtos, utilizando as melhores práticas do framework.

---

## ??? Tecnologias e Ferramentas
* **Framework:** [Laravel 11](https://laravel.com/)
* **Linguagem:** PHP 8.2+
* **Banco de Dados:** MySQL
* **Servidor Local:** Laragon
* **Ferramentas de Teste:** Postman / Navegador

---

## ?? Funcionalidades Implementadas
- [x] **Listagem de Produtos:** Retorno de dados em formato JSON via endpoint API.
- [x] **Migrations:** Estrutura de banco de dados versionada.
- [x] **Eloquent ORM:** Manipulação eficiente de dados.
- [x] **API Resource:** Padronização das respostas da API.

---

## ?? Como Configurar o Projeto Localmente

Siga os passos abaixo para rodar a aplicação na sua máquina:

1. **Clone o repositório:**
   ```bash
   git clone [https://github.com/SEU_USUARIO/api-usuarios.git](https://github.com/SEU_USUARIO/api-usuarios.git)

2. Instale as dependências (Composer):Bashcomposer install

3. Configure o arquivo .env:
- Copie o arquivo de exemplo: cp .env.example .env
- Configure sua conexão com o banco de dados MySQL no arquivo .env

4. Gere a chave da aplicação e rode as migrações:Bashphp artisan key:generate
php artisan migrate

5. Inicie o servidor: Bash php artisan serve

6. Acesse em: http://127.0.0.1:8000/api/products 

Endpoints Principais:

Método - GET | Endpoint - api/products | Descrição - Retorna a lista de produtos cadastrados

Autor:
Pedro H. Felix de Almeida Desenvolvedor PHP | Laravel | C# | .NET | Python | Cybersecurity