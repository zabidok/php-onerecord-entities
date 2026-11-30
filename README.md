# OneRecord Cargo & Code Lists Implementation

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![Doctrine ORM](https://img.shields.io/badge/ORM-Doctrine-orange)](https://www.doctrine-project.org/)
[![Database Support](https://img.shields.io/badge/Database-PostgreSQL-green)](https://www.postgresql.org/)

## 🚀 Overview
This project provides an **open-source implementation** of the **Cargo** data model and its **Code Lists** from the [IATA ONE Record standard](https://iata-cargo.github.io/ONE-Record/), release **2026-07**. It is built with **Doctrine ORM**.

The entities are taken from [zabidok/or](https://github.com/zabidok/or), where they are generated from the ONE Record ontology (`ontology/source/PROVENANCE.md` there names the exact upstream ref). Version 2.0 replaces the 3.1 RC1 model of 1.x and is not backward compatible.

## 🛠 Features
- ✅ **Complete Entity Set** – every class of the ONE Record Cargo ontology and the code lists it references, as reference tables with their members' codes and IRIs.
- ✅ **Doctrine ORM Compatibility** – attribute mapping, `JOINED` inheritance for the Logistics Object hierarchy.
- ✅ **Extensible** – each entity is a thin class over a generated `*Base` mapped superclass (`Zabidok\OneRecordEntities\Generated\…`), so the model stays separate from your own code.
- ✅ **Open-source & Community-driven** – Contributions welcome!

## 🔧 Installation

### 1️⃣ Install via composer
```sh
composer require zabidok/php-onerecord-entities
```

Requires PHP 8.3+, `doctrine/orm` 3 and `symfony/doctrine-bridge` (for the UUID primary keys). Install `symfony/validator` as well if you want the length and pattern constraints the ontology declares on a few properties to be enforced.

### 2️⃣ Configure Doctrine
The mapping expects the `uuid` type and the underscore naming strategy. In a Symfony application (`config/packages/doctrine.yaml`):
```yaml
doctrine:
    dbal:
        types:
            uuid: Symfony\Bridge\Doctrine\Types\UuidType
    orm:
        naming_strategy: doctrine.orm.naming_strategy.underscore
        mappings:
            OneRecordEntities:
                type: attribute
                is_bundle: false
                dir: '%kernel.project_dir%/vendor/zabidok/php-onerecord-entities/src'
                prefix: 'Zabidok\OneRecordEntities'
                alias: OneRecord
```

### 3️⃣ Create the schema
Generate a migration with your usual tooling, or for a quick start:
```sh
php bin/console doctrine:schema:update --force
```

## 📌 Example Usage
Here’s how you can create and persist a `Piece` entity:

```php
use Zabidok\OneRecordEntities\Entity\Core\Piece;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;

$weight = (new Value())->setNumericalValue(12.5);

$piece = (new Piece())
    ->setGoodsDescription('Test cargo')
    ->setGrossWeight($weight);

$entityManager->persist($weight);
$entityManager->persist($piece);
$entityManager->flush();
```

## 🤝 Contributing
We welcome contributions! To contribute:
1. Fork the repository.
2. Create a new branch (`feature-branch-name`).
3. Submit a pull request.

Changes to the model itself belong in the generator of [zabidok/or](https://github.com/zabidok/or); this repository receives its output.

## 📝 License
This project is open-source and available under the [MIT License](LICENSE).
