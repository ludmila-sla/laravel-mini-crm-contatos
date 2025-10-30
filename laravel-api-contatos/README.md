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