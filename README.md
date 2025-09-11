# Customer Payment Importer & Simple Balance Api

Simple application that imports customer payments from CSV files using Symfony Messenger, validates and stores them in database, and provides a JSON API to show customer balances.

---
## Features
- CSV payment import via CLI
- Batch processing with Symfony Messenger (async)
- Payment validation rules (amount and currency format)
- Doctrine ORM for persistence in database
- Application / Domain / Infrastructure architecture
- JSON API for customer balance report

---
## Requirements
- PHP 8.4
- Symfony 7.3
- Composer
- Doctrine ORM
- Messenger Component
- league/csv

---
## CSV Format
Place the file at `/storage` folder with format:

```csv
id,currency,amount,customer_id
819325e5-6fe8-4c44-832b-ee614b98d098,EUR,3815.78,fedbcfc1-2b87-4a57-99c7-ad02b120d057
08285389-bca2-4b44-8b8a-7a762585abc1,EUR,1012.25,fea1b900-cf3f-4112-95c3-d0019e626712
7cb231ef-0c8a-4d59-a345-7a72cd323265,EUR,1762.76,e69494f2-9ca1-49db-95bc-59d6bd585a84
```

- `amount` must be not negative
- `currency` must be in ISO 4217 format

---
## Testing
```bash
./vendor/bin/phpunit
```

---
## Import Process
```bash
php bin/console import:payments
```

Start message consumer:

```bash
php bin/console messenger:consume async_commands
```

Records will be validated, persisted in batches, and stored in `payment` table.

---
## API Endpoint
Once implemented, the API will provide:
```http
GET /api/customers/balances
```

---
## Example response

```json
  {
    "customerId": "002b372a-2e0d-454e-ae9b-5b3c8e15a9fa",
    "balances": [
      {
        "amount": "0.00",
        "currency": "EUR"
      },
      {
        "amount": "-1094.81",
        "currency": "PLN"
      }
    ],
    "invoices": [
      {
        "id": "0aad8446-29af-4cb6-b24c-cc9e2aab3fdf",
        "gross": {
          "amount": "1094.81",
          "currency": "PLN"
        },
        "number": "DP/2021/11/03/91269065"
      },
      {
        "id": "7ec1d8d5-741f-44cf-8306-9b7668030c57",
        "gross": {
          "amount": "2085.06",
          "currency": "EUR"
        },
        "number": "DP/2022/08/08/47114764"
      },
      {
        "id": "b3eccb1c-871f-4712-94e7-ff06eadbe8be",
        "gross": {
          "amount": "3456.83",
          "currency": "EUR"
        },
        "number": "DP/2018/11/03/57350901"
      }
    ]
  },
```

---

## Tooling
- `phpstan/phpstan` (static analysis)
- `rector/rector` (code upgrade)
- `phpunit/phpunit` (tests)

---
## Install dependencies

```bash
composer install
```

---

## License

MIT License — you're free to use and modify.