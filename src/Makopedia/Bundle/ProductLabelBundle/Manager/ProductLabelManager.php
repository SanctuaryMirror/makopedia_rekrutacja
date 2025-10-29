<?php

namespace Makopedia\Bundle\ProductLabelBundle\Manager;

use Doctrine\ORM\EntityManagerInterface;
use Makopedia\Bundle\ProductLabelBundle\Entity\ProductLabel;
use Oro\Bundle\ProductBundle\Entity\Product;

class ProductLabelManager
{
    private $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function assignLabelToProduct(Product $product, ProductLabel $label)
    {
        if (!$product->getLabels()->contains($label)) {
            $product->addLabel($label);
            $this->em->persist($product);
            $this->em->flush();
        }
    }

    public function removeLabelFromProduct(Product $product, ProductLabel $label)
    {
        if ($product->getLabels()->contains($label)) {
            $product->removeLabel($label);
            $this->em->persist($product);
            $this->em->flush();
        }
    }

    public function getProductsByLabelCode(string $code, int $page = 1, int $limit = 10)
    {
        return $this->em->getRepository(Product::class)
            ->createQueryBuilder('p')
            ->join('p.labels', 'l')
            ->where('l.code = :code')
            ->setParameter('code', $code)
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
