## Docplanner - Revenue recruitment task

### Goal

The goal of the task is to load data from .csv files, store them in database and then create an API endpoint that returns customers balance report.

#### Part I
There's a file in `storage` directory, `payments.csv`. It contains data which needs to be stored in `payment` table.
In this part your job is to properly validate and store data from `payments.csv`. 

- Amount cannot be negative.
- Currency should be in ISO 4217 format.
- If you think there should be validation of additional conditions, add them.
- Keep in mind that import can be made for very large files.

We've prepared a boilerplate to make it easier. Implement method `processFile` in `ImportPaymentsCommand`. 

#### Part II
Implement API endpoint in `CustomerController` which will return json with customers balance report.

- APi should be able to return report for many customers, by default for all.
- Keep in mind that there are more than one currency in invoice and payment table.
- Balance for customer is difference of payment amount sum and invoice gross amount sum. `balance = sum(payment.amount) - sum(invoice.gross)`

We've prepared a boilerplate to make it easier. Implement method `get` in `DoctrineCustomerBalanceQuery`.

Example response below:
```json
[
  {
    "customerId": "id1",
    "balances": [
      {
        "amount": "-100.34",
        "currency": "PLN"
      },
      {
        "amount": "200.12",
        "currency": "EUR"
      }
    ],
    "invoices": [
      {
        "id": "id2",
        "gross": {
          "amount": "200.12",
          "currency": "EUR"
        }, 
        "number": "123"
      }
    ]
  }
]
```

#### Additional information
- If you see places that can be improved or refactored, feel free to do so. You don't have to implement the code, leave us a comment telling us what you would change and how.
- We expect You will implement it as `production ready`. That is, you will make every effort to limit the impact of unexpected production conditions.
- As with any software, an added advantage will be the ease of making changes and maintaining the application in the future.
- Bug less release is a factor which ensures that we sleep well at night. Tests are a good way to achieve it. We expect you to write tests for the code you write.
- Feel free to make any changes in database or prepared code.
- If you have any questions regarding the task, don't hesitate to ask.  

Good luck! :)


### Technicals and tips
- Repository is based on PHP 8.1 and Symfony 6.1.
- PHPUnit version is 10.0.19.
- Some tools which we think can be useful are pre-installed, feel free to use them and add any that are missing.

### Installation

The project is dockerized and configured to work with docker-compose
- to run the container, use `docker-compose up -d`
- after a while, the app should be accessible on `http://localhost:3160`
- use `make db` to set up database
- use `make messenger` to set up symfony messenger
