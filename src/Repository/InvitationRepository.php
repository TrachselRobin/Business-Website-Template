<?php

namespace App\Repository;

use App\Entity\Invitation;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Invitation>
 */
class InvitationRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry                         $registry,
        private readonly EntityManagerInterface $entityManager
    )
    {
        parent::__construct($registry, Invitation::class);
    }

    public function consumeToken(
        string   $tokenHash,
        callable $onAccept
    ): bool
    {
        return $this->entityManager->wrapInTransaction(
            function () use ($tokenHash, $onAccept): bool {
                $invitation = $this->findOneBy([
                    'tokenHash' => $tokenHash,
                ]);

                if ($invitation === null) {
                    return false;
                }

                $user = $invitation->getUser();

                $this->entityManager->refresh(
                    $user,
                    LockMode::PESSIMISTIC_WRITE
                );

                $this->entityManager->refresh(
                    $invitation,
                    LockMode::PESSIMISTIC_WRITE
                );

                if (
                    $invitation->getUsedAt() !== null ||
                    $invitation->getExpiresAt() <= new DateTimeImmutable() ||
                    $user->getPassword() !== null
                ) {
                    return false;
                }

                $onAccept($user);
                $invitation->setUsedAt(new DateTimeImmutable());

                return true;
            }
        );
    }

    public function save(Invitation $invitation): void
    {
        $this->entityManager->persist($invitation);
        $this->entityManager->flush();
    }

//    /**
//     * @return Invitation[] Returns an array of Invitation objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('i.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Invitation
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
