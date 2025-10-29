<?php

namespace Makopedia\Bundle\ProductLabelBundle\Entity\Extension;

use Doctrine\ORM\Event\LoadClassMetadataEventArgs;
use Oro\Bundle\ProductBundle\Entity\Product;
use Doctrine\ORM\Mapping\ClassMetadata;

class ProductExtensionListener
{
    public function loadClassMetadata(LoadClassMetadataEventArgs $args)
    {
        $metadata = $args->getClassMetadata();

        if ($metadata->getName() === Product::class) {
            $metadata->mapManyToMany([
                'fieldName' => 'productLabels',
                'targetEntity' => 'Makopedia\Bundle\ProductLabelBundle\Entity\ProductLabel',
                'mappedBy' => 'products',
                'joinTable' => ['name' => 'makopedia_product_label'],
            ]);
        }
    }
}
