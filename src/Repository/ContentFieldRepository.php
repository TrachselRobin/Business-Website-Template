<?php

namespace App\Repository;

use App\Entity\ContentField;
use App\Entity\Page;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<ContentField> */
class ContentFieldRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContentField::class);
    }

    public function findField(string $page, string $component, string $field): ?ContentField
    {
        return $this->find(ContentField::key($page, $component, $field));
    }

    public function findOrCreatePage(string $id, string $name): Page
    {
        return $this->getEntityManager()->find(Page::class, $id) ?? new Page($id, $name);
    }

    public function save(ContentField $field): void
    {
        $entityManager = $this->getEntityManager();
        $entityManager->persist($field->page);
        if ($field->media !== null) {
            $entityManager->persist($field->media);
        }
        $entityManager->persist($field);
        $entityManager->flush();
    }

    public function remove(ContentField $field): void
    {
        $entityManager = $this->getEntityManager();
        $entityManager->remove($field);
        $entityManager->flush();
    }
}
