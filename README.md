# php-onerecord-entities

Doctrine ORM entities for the [IATA ONE Record](https://iata-cargo.github.io/ONE-Record/) data model, release **2026-07**: the Cargo ontology and the code lists it references, mapped to PostgreSQL.

The classes are generated from the ontology in [zabidok/or](https://github.com/zabidok/or), a ONE Record server implementation, and copied here so that any PHP application can store ONE Record data without running that server. This release is taken from or **v0.7.0** (ontology ref `2026-07+d6fbefb`, the 2026-07 release plus the upstream fix IATA-Cargo/ONE-Record#429).

## What is inside

| Namespace | Contents |
| --- | --- |
| `Zabidok\OneRecordEntities\Entity\Abstract` | Hierarchy roots: `LogisticsObject`, `PhysicalLogisticsObject`, `LogisticsAction`, `LogisticsActivity`, `LogisticsAgent`, `LogisticsService` |
| `…\Entity\Core`, `Agent`, `Action`, `Activity`, `Common`, `Distribution`, `Service`, `BillingSettlement`, `DG`, `LiveAnimals`, `Event` | The ontology classes, one entity per class: `Shipment`, `Piece`, `Waybill`, `Booking`, `TransportMovement`, `LogisticsEvent` and the rest |
| `…\Entity\Embedded` | Value classes such as `Value`, `Address`, `Dimensions`, `Party`, `CodeListElement` (stored as their own tables) |
| `…\Entity\CodeList` | 46 reference lists (`MeasurementUnitCode`, `SpecialHandlingCode`, `StatusCode`, …) keyed by their code |
| `…\Entity\Enum` | `CodeListElement` subtypes: `AccountType`, `ContactDetailType`, `ContactRole`, `SensorType`, and the project lists `AirportCode`, `CountryCode`, `PackageTypeCode` |
| `…\Generated\Enum` | 13 PHP backed enums for the ontology's closed value sets (`LoadType`, `BookingStatus`, `WaybillType`, …) |

151 entities in total. Every entity is a complete, attribute-mapped class with getters and setters for each ontology property.

## Requirements

- PHP 8.3 or newer
- `doctrine/orm` 3
- `symfony/doctrine-bridge` and `symfony/uid` (UUID primary keys)
- PostgreSQL. The mapping is generated and verified against PostgreSQL 16; other platforms are not tested.
- Optional: `symfony/validator`, to enforce the length and pattern constraints the ontology declares on a few properties (for example the airline prefix of a waybill).

## Installation

```sh
composer require zabidok/php-onerecord-entities
```

## Configuring Doctrine

The mapping needs two settings: the `uuid` DBAL type and the underscore naming strategy.

### Symfony

```yaml
# config/packages/doctrine.yaml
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

### Plain Doctrine

```php
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Types\Type;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\UnderscoreNamingStrategy;
use Doctrine\ORM\ORMSetup;
use Symfony\Bridge\Doctrine\Types\UuidType;

Type::addType('uuid', UuidType::class);

$config = ORMSetup::createAttributeMetadataConfig([__DIR__.'/vendor/zabidok/php-onerecord-entities/src']);
$config->setNamingStrategy(new UnderscoreNamingStrategy(CASE_LOWER, true));

$connection = DriverManager::getConnection(['driver' => 'pdo_pgsql', /* host, dbname, user, password */], $config);
$entityManager = new EntityManager($connection, $config);
```

## Creating the schema

Generate a migration with your usual tooling (`make:migration` / `doctrine:migrations:diff`), or for a quick start:

```sh
php bin/console doctrine:schema:update --force
```

## Usage

```php
use Zabidok\OneRecordEntities\Entity\CodeList\MeasurementUnitCode;
use Zabidok\OneRecordEntities\Entity\Core\Piece;
use Zabidok\OneRecordEntities\Entity\Embedded\Value;

$kilogram = $entityManager->find(MeasurementUnitCode::class, 'KGM');

$weight = (new Value())
    ->setNumericalValue(12.5)
    ->setUnit($kilogram);

$piece = (new Piece())
    ->setGoodsDescription('Spare parts')
    ->setGrossWeight($weight);

$entityManager->persist($weight);
$entityManager->persist($piece);
$entityManager->flush();
```

## Mapping notes

- **Inheritance.** `LogisticsObject`, `LogisticsEvent`, `PieceGroup` and `CodeListElement` are roots of `JOINED` hierarchies with a `dtype` discriminator column. Query the root to get every subtype.
- **Reference lists.** A class in `Entity\CodeList` is a table keyed by the member's code, with label, description and `sameAs` columns, and implements `Entity\ReferenceListEntry`. The ontology's members and their IRIs are listed in each class's `MEMBER_IRIS` constant, and `getIri()` returns the IRI for a known code. **The library ships the tables, not their rows**: seed the codes your application uses before referencing them.
- **Remote objects.** `LogisticsObject` carries `isRemote` and `externalUri`, so a row can stand in for a Logistics Object hosted on another ONE Record server.
- **Empty versus unset collections.** Doctrine cannot tell a collection that was never set from one set to `[]`. Entities that implement `Entity\CollectionPresenceAware` (the `LogisticsObject` and `LogisticsEvent` hierarchies and a few embedded classes) keep that distinction in an `explicitly_empty_collections` JSON column: call `markCollectionExplicitlyEmpty('propertyName')` when an empty list is meaningful.

## Upgrading from 2.x

3.0 follows zabidok/or#525, where the generator stopped producing a `*Base` mapped superclass plus an empty subclass for each ontology class:

- The `Zabidok\OneRecordEntities\Generated\…\*Base` classes are gone; the properties and mapping live in the `Entity` classes. Code that type-hinted or extended a `*Base` class must use the `Entity` class instead. `Generated\Enum` is unchanged.
- Schema changes: the `logistics_event_leaf` table is dropped; `explicitly_empty_collections` is added to `logistics_object`, `logistics_event`, `party`, `booking_segment`, `booking_preferences`, `line_item_package` and `waybill_line_item`; new tables `airport_code`, `country_code` and `package_type_code`. Generate a migration after upgrading.

## Contributing

The entities are generated, so changes to the model belong in the generator of [zabidok/or](https://github.com/zabidok/or); this repository receives its output. Issues about packaging or documentation are welcome here.

## License

MIT.
