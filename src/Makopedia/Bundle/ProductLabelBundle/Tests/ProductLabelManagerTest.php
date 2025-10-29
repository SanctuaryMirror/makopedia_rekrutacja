<?php

namespace Makopedia\Bundle\ProductLabelBundle\Tests\Unit;

use Makopedia\Bundle\ProductLabelBundle\Manager\ProductLabelManager;
use Doctrine\ORM\EntityManagerInterface;
use Oro\Bundle\EntityBundle\ORM\DoctrineHelper;
use PHPUnit\Framework\TestCase;
use Makopedia\Bundle\ProductLabelBundle\Entity\ProductLabel;
use Oro\Bundle\ProductBundle\Entity\Product;

class ProductLabelManagerTest extends TestCase
{
    public function testAssignRemoveUsesConnectionWhenProductNoMethods()
    {
        $doctrine = $this->createMock(DoctrineHelper::class);
        $em = $this->createMock(EntityManagerInterface::class);
        $conn = $this->getMockBuilder(\Doctrine\DBAL\Connection::class)
            ->disableOriginalConstructor()
            ->getMock();

        $em->method('getConnection')->willReturn($conn);
        $conn->expects($this->once())->method('insert');
        $conn->expects($this->once())->method('delete');

        $manager = new ProductLabelManager($em);
        $product = $this->createMock(Product::class);
        $product->method('getId')->willReturn(123);

        $label = $this->createMock(ProductLabel::class);
        $label->method('getId')->willReturn(321);

        $manager->assignLabelToProduct($product, $label);
        $manager->removeLabelFromProduct($product, $label);
    }
}
