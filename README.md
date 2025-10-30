# Desafio Técnico – Mini CRM de Contatos

Construa uma pequena API REST em Laravel para gerenciar contatos e acompanhar, em tempo real, a evolução do score desses contatos quando um processamento assíncrono for executado.

A solução **deve** demonstrar o uso de:

- CRUD completo (HTTP JSON)  
- **Form Requests** para validação de entrada  
- **API Resources** para serialização de saída  
- **Jobs** (dispatch + queue worker)  
- **Observers**  
- **Events & Listeners**  
- **Laravel Reverb** (broadcasting em tempo real)  


## 1. Escopo Funcional

### Modelo `Contact`

| Campo        | Tipo                 | Regras / Default                           |
|--------------|----------------------|--------------------------------------------|
| `id`         | bigint / PK          | auto-increment                             |
| `name`       | string               | obrigatório                                |
| `email`      | string único         | obrigatório \| formato e-mail              |
| `phone`      | string               | obrigatório                                |
| `score`      | integer              | default **0**                              |
| `processed_at` | timestamp nullable | preenchido após processamento do score     |
| Timestamps   | `created_at`, `updated_at`, `deleted_at` (soft delete)            |

### Endpoints CRUD

| Método | Rota                      | Ação                     |
|--------|---------------------------|--------------------------|
| POST   | `/api/contacts`           | Criar contato            |
| GET    | `/api/contacts`           | Listar contatos          |
| GET    | `/api/contacts/{id}`      | Mostrar contato          |
| PUT    | `/api/contacts/{id}`      | Atualizar contato        |
| DELETE | `/api/contacts/{id}`      | Excluir contato (soft)   |

### Fluxo Processar Score

1. Endpoint
   POST /api/contacts/{id}/process-score

2. A rota dispatcha o job `ProcessContactScore` na fila contacts.

3. O job (simule carga pesada com `sleep(2)` ou cálculo aleatório) deve:

   * Atribuir um score aleatório entre 0 – 100.
   * Atualizar `processed_at`.
   * Disparar o evento `ContactScoreProcessed`.

4. **Listener**

   * Gravar em `storage/logs/contact.log` ➜ **ID, email, novo score, timestamp**.

5. **Broadcast** via **Reverb**

   * Canal público: `contacts.{id}`.
   * Front-end conectado recebe o objeto atualizado em tempo real.

---

## 2. Requisitos Técnicos

| Área               | Detalhes                                                                                                                                                                   |
| ------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Queues**         | Use **Redis**. <br/>Comando sugerido:<br/>`php artisan queue:work --queue=contacts`                                                  |
| **Reverb**         | Inicie com:<br/>`php artisan reverb:start`<br/>Inclua no README um exemplo JavaScript de assinatura do canal.                      |
| **Form Requests**  | Crie classes específicas para **store** e **update** garantindo validação centralizada.                                             |
| **API Resources**  | Serialize todas as respostas JSON (inclusive erros) usando **Laravel Resource** / **Resource Collection**.                          |
| **Observer**       | `ContactObserver`<br/>• `saving` → normalizar telefone (somente dígitos).<br/>• `created` → logar criação.                          |
| **Autenticação**   | Opcional — bônus se utilizar **Laravel Passport**.                                                                                   |
| **Documentação**   | Este README deve explicar:<br/>• Setup (Laravel Sail ou Docker).<br/>• Como rodar o worker e o Reverb.<br/>• Exemplo de escuta de canal em JS. |

---

## 3. Critérios de Avaliação

| ✅ | Critério                                                                                         |
|----|--------------------------------------------------------------------------------------------------|
|    | Uso correto de **Form Requests** e **API Resources**                                             |
|    | Emprego adequado de **Jobs, Events, Listeners e Observers**                                      |
|    | **Broadcast** funcionando via Reverb                                                             |
|    | Estrutura e organização do código                                                                |
|    | Qualidade dos **testes** e cobertura do fluxo principal                                          |
|    | Clareza da documentação e **facilidade de setup**      
     

---

## 4. Entrega

1. **Clone** este repositório e implemente sua solução.
2. Faça *commit* em uma branch (`main` ou `develop`) e **publique**.
3. Prazo de entrega: **1 SEMANA** (máx).
   Concentre-se em qualidade, não em escopo extra.

---

Boa sorte 🚀





# Laravel Mini CRM - Contatos
Setup

1. Local (sem Docker)

- Clone o repositório:
git clone <repo-url>

- Entre na pasta do projeto:
cd laravel-api-contatos

- Instale dependências:
composer install

- Configure o .env (copie de .env.example) e ajuste DB_CONNECTION para sqlite ou outro banco que quiser.

- Crie o banco (se sqlite):
touch database/database.sqlite

- Rode as migrations:
php artisan migrate

- Inicie o servidor:
php artisan serve

2. Com Sail (Laravel oficial)

- Instale Sail (se ainda não tiver):
composer require laravel/sail --dev

- Suba os containers:
./vendor/bin/sail up -d

- Rode migrations:
./vendor/bin/sail artisan migrate

- Inicie o worker da fila (opcional, para jobs):
./vendor/bin/sail artisan queue:work

3. Com Docker Compose (alternativa)

- Configure docker-compose.yml conforme seu ambiente.

- Suba os containers:
docker-compose up -d

- Rode migrations dentro do container da aplicação:
docker-compose exec app php artisan migrate

- Inicie o worker de fila (opcional):
docker-compose exec app php artisan queue:work


## Endpoints da API

| Método   | Rota                               | Descrição                          |
|----------|---------------------------------   |------------------------------------|
| POST     | `/api/contacts`                    | Criar um novo contato              |
| GET      | `/api/contacts`                    | Listar todos os contatos           |
| GET      | `/api/contacts/{id}`               | Buscar um contato específico       |
| PUT      | `/api/contacts/{id}`               | Atualizar um contato               |
| DELETE   | `/api/contacts/{id}`               | Excluir um contato (soft delete)   |
| POST     | `/api/contacts/{id}/process-score` | Processar score do contato         |

## Processar Score

### Rota: POST /api/contacts/{id}/process-score

- Dispara o job ProcessContactScore na fila contacts.

- Job gera score aleatório 0–100, atualiza processed_at e dispara evento ContactScoreProcessed.

- Listener grava no log storage/logs/contact.log.

+ Atualiza o front-end via Reverb no canal público contacts.{id}.



## Reverb - Exemplo de escuta em JavaScript
```javascript
import { Reverb } from '@reverbhq/reverbjs';

const reverb = new Reverb({
  appId: 'your-app-id',
  host: 'http://localhost:8080',
  port: 8080,
});

reverb.subscribe(`contacts.${contactId}`, (data) => {
    console.log('Contato atualizado:', data);
});

## Testes

O projeto possui testes unitários para o modelo Contact. Eles verificam:

- Criação, listagem, exibição, atualização e exclusão de contatos.

- Dispatch do job ProcessContactScore e disparo do evento ContactScoreProcessed.

### Como rodar os testes:


php artisan test


O teste usa SQLite em memória para não afetar o banco real.

## Logs

O listener LogContactScoreProcessed grava em storage/logs/contact.log:

- id do contato
- email
- score gerado
- timestamp

### Exemplo:

[2025-10-30 15:00:00] Score processed: {"id":1,"email":"teste@example.com","score":87,"timestamp":"2025-10-30 15:00:00"}


O canal de log é configurado no Laravel como contact em config/logging.php.