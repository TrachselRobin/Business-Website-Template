<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /** @return array{total: int, active: int} */
    public function accountTotals(): array
    {
        return $this->createQueryBuilder('account')
            ->select('COUNT(account.id) AS total', 'COUNT(account.password) AS active')
            ->getQuery()
            ->getSingleResult();
    }

    /** @return list<array{email: string, roleName: string, activated: int}> */
    public function listAccounts(): array
    {
        return $this->createQueryBuilder('account')
            ->select('account.email', 'accountRole.name AS roleName')
            ->addSelect('CASE WHEN account.password IS NULL THEN 0 ELSE 1 END AS activated')
            ->innerJoin('account.role', 'accountRole')
            ->orderBy('account.email', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }
}
