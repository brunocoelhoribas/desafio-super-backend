# Desafio Backend Super - Gateway de Pagamentos Multi-adquirência

Este repositório contém a implementação de uma API RESTful desenvolvida em Laravel para gerir transações de pagamento (PIX e Saque). O sistema foi projetado para suportar múltiplos gateways de pagamento (multi-adquirência) de forma escalável, permitindo que diferentes utilizadores operem através de diferentes provedores (SubadqA e SubadqB).

## Tecnologias Utilizadas

* Linguagem: PHP 8.2+
* Framework: Laravel 10
* Banco de Dados: MySQL 8
* Processamento Assíncrono: Laravel Queues (Database Driver)

## Como Executar o Projeto

Este projeto pode ser executado tanto em ambiente local (PHP/Composer/MySQL instalados na máquina) quanto via Docker (Laravel Sail).

### Opção 1: Execução Local (Recomendado)

Pré-requisitos: PHP 8+, Composer e MySQL.

1. Clone o repositório e aceda à pasta:
   git clone <URL_DO_SEU_REPOSITORIO>
   cd <NOME_DA_PASTA>

2. Instale as dependências do PHP:
   composer install

3. Configure o ambiente:
   Copie o arquivo .env.example para .env e configure as credenciais do seu banco de dados MySQL local (DB_DATABASE, DB_USERNAME, DB_PASSWORD).
   cp .env.example .env
   php artisan key:generate

4. Execute as migrações e seeders:
   Este passo irá criar as tabelas e gerar dois utilizadores de teste com tokens de acesso válidos.
   php artisan migrate:fresh --seed

   *Atenção:* Copie os Tokens de Acesso (Bearer Tokens) exibidos no terminal após este comando.

5. Inicie o servidor de desenvolvimento:
   php artisan serve

6. Inicie o processador de filas (Em um novo terminal):
   Necessário para processar a simulação dos Webhooks.
   php artisan queue:work

### Opção 2: Execução via Docker (Laravel Sail)

Caso possua o Docker instalado:

1. ./vendor/bin/sail up -d
2. ./vendor/bin/sail composer install
3. ./vendor/bin/sail artisan migrate:fresh --seed
4. ./vendor/bin/sail artisan queue:work

---

## Estrutura e Decisões Técnicas

A arquitetura foi desenhada focando nos princípios SOLID e na capacidade de extensão, garantindo que novos gateways possam ser adicionados com o mínimo de alteração no código existente.

### Padrões de Projeto

1. Strategy Pattern
   Utilizado para encapsular a lógica de comunicação com cada subadquirente (SubadqAService, SubadqBService). O Controller comunica apenas através da interface GatewayStrategy, desconhecendo a implementação concreta.

2. Factory Pattern
   A classe GatewayFactory é responsável por instanciar o serviço correto baseando-se na configuração do utilizador (gateway_provider) armazenada no banco de dados.

3. DTOs (Data Transfer Objects)
   Utilizados para normalizar a entrada e saída de dados. Como cada gateway retorna respostas com estruturas diferentes, os DTOs padronizam essas informações antes de serem devolvidas ao Controller.

### Fluxo Assíncrono e Simulação de Webhook

Para atender ao requisito de simular o recebimento de um webhook em ambiente local:

1. Uma transação é criada com status "pending".
2. Um Job (SimulateWebhookJob) é despachado para a fila.
3. O Job aguarda um tempo simulado (2 segundos).
4. O Job realiza uma requisição HTTP POST interna para a rota /api/webhooks/{provider} da própria aplicação.
5. O WebhookController processa o payload e atualiza o status da transação para "paid" ou "confirmed".

### Observação sobre Mocks Externos

Durante o desenvolvimento, a API Mock externa fornecida na documentação do desafio retornou erros de limite de uso excedido (HTTP 429/Usage Limit Error).

Para garantir a estabilidade dos testes e a validação da lógica arquitetural, foi implementado um Fallback Local nos serviços. As chamadas HTTP reais permanecem no código, mas a resposta é simulada internamente pelas classes de serviço para permitir a conclusão do fluxo.

---

## Documentação da API

Para facilitar os testes e a avaliação da API, uma Coleção do Postman totalmente configurada foi incluída neste repositório.

1. Localize o arquivo `postman/desafio-super-backend.postman_collection.json` na raiz do projeto.
2. Abra o Postman e clique no botão **Import**.
3. Arraste e solte o arquivo para dentro do Postman.
4. Todos os endpoints (PIX, Saque) já estão pré-configurados.

> **Nota:** Lembre-se de atualizar o cabeçalho `Authorization` nas requisições com o Bearer Token gerado durante o processo de seeding do banco de dados (`php artisan migrate:fresh --seed`).

Headers Obrigatórios:
* Authorization: Bearer <SEU_TOKEN>
* Accept: application/json

### 1. Gerar PIX
POST /api/pix

Payload:
{
"amount": 100.50
}

Retorno: 201 Created (Status: pending). Após alguns segundos, o status será atualizado via Webhook.

### 2. Solicitar Saque
POST /api/withdraw

Payload:
{
"amount": 500.00,
"bank_code": "260",
"agency": "0001",
"account_number": "123456-7"
}

### 3. Testes Automatizados
Para rodar a suíte de testes:

php artisan test
