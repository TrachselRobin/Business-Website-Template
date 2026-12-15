<?php

namespace App\Repository;

use App\Entity\Invitation;
use App\Enum\InvitationFilter;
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
    ) {
        parent::__construct($registry, Invitation::class);
    }

    public function consumeToken(
        string   $tokenHash,
        callable $onAccept
    ): bool {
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

                if (!$invitation->canBeAccepted()) {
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

    /**
     * @return list<array{email: string, createdAt: DateTimeImmutable, expiresAt: DateTimeImmutable, usedAt: ?DateTimeImmutable, status: string}>
     */
    public function listByStatus(InvitationFilter $filter): array
    {
        $active = 'invitation.usedAt IS NULL AND invitation.expiresAt > :now AND account.password IS NULL';

        return $this->createQueryBuilder('invitation')
            ->select('account.email', 'invitation.createdAt', 'invitation.expiresAt', 'invitation.usedAt')
            ->addSelect("CASE
                WHEN invitation.usedAt IS NOT NULL THEN 'used'
                WHEN invitation.expiresAt <= :now THEN 'expired'
                WHEN account.password IS NOT NULL THEN 'activated'
                ELSE 'active'
            END AS status")
            ->innerJoin('invitation.user', 'account')
            ->where($filter === InvitationFilter::ACTIVE ? $active : "NOT ($active)")
            ->setParameter('now', new DateTimeImmutable())
            ->orderBy('invitation.createdAt', 'DESC')
            ->addOrderBy('invitation.id', 'DESC')
            ->getQuery()
            ->getArrayResult();
    }
}
