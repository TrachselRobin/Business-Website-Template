<?php

namespace App\Repository;

use App\Entity\Invitation;
use App\Entity\User;
use App\Enum\InvitationFilter;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query;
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

    /** @param callable(User): void $onAccept */
    public function consumeToken(string $tokenHash, callable $onAccept): bool
    {
        return $this->changeOpenInvitation(
            $this->findOneBy(['tokenHash' => $tokenHash]),
            static function (Invitation $invitation, User $user) use ($onAccept): void {
                $onAccept($user);
                $invitation->setUsedAt(new DateTimeImmutable());
            }
        );
    }

    public function deleteOpen(int $id): bool
    {
        return $this->changeOpenInvitation(
            $this->find($id),
            function (Invitation $invitation): void {
                $this->entityManager->remove($invitation);
            }
        );
    }

    /** @param callable(Invitation, User): void $change */
    private function changeOpenInvitation(?Invitation $invitation, callable $change): bool
    {
        $user = $invitation?->getUser();
        if ($invitation === null || $user === null) {
            return false;
        }

        return $this->entityManager->wrapInTransaction(function () use ($invitation, $user, $change): bool {
            // Lock in the same order for activation, deletion and reissuing.
            $this->entityManager->refresh($user, LockMode::PESSIMISTIC_WRITE);
            $current = $this->createQueryBuilder('invitation')
                ->where('invitation.id = :id')
                ->setParameter('id', $invitation->getId())
                ->getQuery()
                ->setHint(Query::HINT_REFRESH, true)
                ->setLockMode(LockMode::PESSIMISTIC_WRITE)
                ->getOneOrNullResult();

            if (!$current instanceof Invitation || !$current->canBeAccepted()) {
                return false;
            }

            $change($current, $user);

            return true;
        });
    }

    public function save(Invitation $invitation): void
    {
        $this->entityManager->persist($invitation);
        $this->entityManager->flush();
    }

    /**
     * @return list<array{id: int, email: string, createdAt: DateTimeImmutable, expiresAt: DateTimeImmutable, usedAt: ?DateTimeImmutable, status: string}>
     */
    public function listByStatus(InvitationFilter $filter): array
    {
        $active = 'invitation.usedAt IS NULL AND invitation.expiresAt > :now AND account.password IS NULL';

        return $this->createQueryBuilder('invitation')
            ->select('invitation.id', 'account.email', 'invitation.createdAt', 'invitation.expiresAt', 'invitation.usedAt')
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
