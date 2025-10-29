<?php

declare(strict_types=1);

namespace Makopedia\Bundle\ProductLabelBundle\Migrations\Schema;

use Doctrine\DBAL\Schema\Schema;
use Oro\Bundle\MigrationBundle\Migration\Migration;
use Oro\Bundle\MigrationBundle\Migration\QueryBag;

class MakopediaProductLabelBundle implements Migration
{
    public function up(Schema $schema, QueryBag $queries): void
    {
        $table = $schema->createTable('makopedia_product_label');
        $table->addColumn('id', 'integer', ['autoincrement' => true]);
        $table->addColumn('name', 'string', ['length' => 255]);
        $table->addColumn('code', 'string', ['length' => 64]);
        $table->addColumn('is_active', 'boolean', ['default' => true]);
        $table->addColumn('created_at', 'datetime', []);
        $table->addColumn('updated_at', 'datetime', []);
        $table->setPrimaryKey(['id']);
        $table->addUniqueIndex(['name']);
        $table->addUniqueIndex(['code']);

        $productLabelTable = $schema->createTable('makopedia_product_label_to_product');
        $productLabelTable->addColumn('product_id', 'integer');
        $productLabelTable->addColumn('label_id', 'integer');
        $productLabelTable->setPrimaryKey(['product_id', 'label_id']);
        $productLabelTable->addForeignKeyConstraint('oro_product', ['product_id'], ['id'], ['onDelete' => 'CASCADE']);
        $productLabelTable->addForeignKeyConstraint('makopedia_product_label', ['label_id'], ['id'], ['onDelete' => 'CASCADE']);
    }
}