# Projeto de Treinamento - Pair Programming

## Objetivo

Este projeto foi criado especificamente para treinamento de pair programming na vaga de **Especialista II**. O projeto é funcional e pode ser executado, porém contém problemas intencionais e desafios incrementais que devem ser identificados e resolvidos durante a sessão de pair programming.

## Como Rodar

1. **Instalar dependências:**
   ```bash
   composer install
   ```

2. **Configurar banco de dados:**
   ```bash
   php bin/setup.php
   ```

3. **Iniciar servidor:**
   ```bash
   php -S localhost:8000 -t public
   ```

4. **Testar endpoints:**
   ```bash
   # Criar customer
   curl -X POST http://localhost:8000/customers \
     -H "Content-Type: application/json" \
     -d '{"name":"João Silva","email":"joao@example.com"}'

   # Buscar customer
   curl http://localhost:8000/customers/1

   # Criar order
   curl -X POST http://localhost:8000/orders \
     -H "Content-Type: application/json" \
     -d '{"customer_id":1,"amount":100.50,"status":"pending"}'

   # Listar orders
   curl http://localhost:8000/orders
   ```

## Estrutura do Projeto

```
.
├── bin/
│   └── setup.php          # Script de setup do banco
├── public/
│   └── index.php          # Ponto de entrada HTTP
├── src/
│   ├── Controller/        # Controllers HTTP
│   ├── Domain/            # Entidades de domínio
│   ├── Repository/        # Acesso a dados
│   ├── Service/           # Lógica de negócio
│   └── Database.php       # Conexão PDO
├── tests/                 # Testes PHPUnit
└── var/                   # Banco SQLite (gerado)
```

## Desafios Identificados

O projeto contém **6 desafios principais** marcados com `// TODO:` no código. Durante a sessão de pair programming, espera-se que o candidato:

### 1. Código Ruim (Refatoração)
**Localização:** `src/Controller/*`, `src/Service/*`

**Problema:**
- Controllers com métodos longos e múltiplas responsabilidades
- Validação misturada com lógica de negócio
- Tratamento de erro e formatação de resposta no mesmo lugar

**O que se espera:**
- Identificar violações de Single Responsibility Principle
- Propor separação de responsabilidades (validação, formatação, tratamento de erro)
- Discutir trade-offs de diferentes abordagens (DTOs, Response objects, etc.)

### 2. Bug de Validação
**Localização:** `src/Service/OrderService.php` (método `createOrder`)

**Problema:**
- Permite criação de order com `amount` negativo ou zero
- Não valida valores inválidos

**O que se espera:**
- Identificar o bug através de testes ou análise de código
- Corrigir a validação
- Discutir onde colocar validações (Service vs Domain vs Controller)

### 3. Problema de Performance (N+1)
**Localização:** `src/Repository/OrderRepository.php` e `src/Service/OrderService.php`

**Problema:**
- `GET /orders` faz N+1 queries: busca orders e depois busca customer para cada order
- Não usa JOIN para trazer dados relacionados

**O que se espera:**
- Identificar o problema de performance
- Propor solução com JOIN
- Discutir trade-offs (eager loading vs lazy loading, quando usar)

### 4. Regra de Negócio Frágil
**Localização:** `src/Service/OrderService.php` (método `createOrder`)

**Problema:**
- `status` é string livre, aceita qualquer valor
- Não há enum ou validação de transições de estado

**O que se espera:**
- Propor introdução de enum para status
- Discutir validação de transições de estado
- Considerar padrões como State Machine se apropriado

### 5. Vulnerabilidade de Segurança (SQL Injection)
**Localização:** `src/Repository/OrderRepository.php` (método `findById`)

**Problema:**
- SQL montado com concatenação direta de variável
- Vulnerável a SQL injection

**O que se espera:**
- Identificar a vulnerabilidade
- Corrigir usando prepared statements
- Discutir importância de segurança e outras vulnerabilidades comuns

### 6. Testes Ausentes
**Localização:** `tests/*`

**Problema:**
- Estrutura de testes criada mas sem implementação
- Apenas testes placeholder com `@todo`

**O que se espera:**
- Implementar pelo menos alguns testes unitários e de integração
- Discutir estratégias de teste (unitário vs integração, mocking, fixtures)
- Considerar cobertura e casos de borda

## Dinâmica de Pair Programming

Durante a sessão, espera-se que o candidato:

1. **Pensar em voz alta:** Explicar o raciocínio ao analisar o código
2. **Discutir trade-offs:** Não apenas implementar, mas avaliar alternativas
3. **Abordagem incremental:** Resolver problemas um de cada vez, testando após cada mudança
4. **Fazer perguntas:** Questionar requisitos e decisões de design quando necessário
5. **Código limpo:** Manter código legível e bem estruturado durante refatorações

## Tecnologias

- **PHP 8.2+** com tipagem forte (`declare(strict_types=1)`)
- **Composer** com autoload PSR-4
- **SQLite** via PDO
- **PHPUnit** para testes
- **PSR-12** para formatação de código

## Notas Importantes

- O projeto **não usa frameworks** (Laravel, Symfony, Slim, etc.)
- Rotas HTTP são implementadas manualmente em `public/index.php`
- Banco de dados SQLite é criado automaticamente em `var/app.sqlite`
- Todos os problemas estão marcados com `// TODO:` no código

---

**Boa sorte na sessão de pair programming! 🚀**
