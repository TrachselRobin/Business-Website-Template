<?php

namespace App\Service;

use App\Entity\Invitation;
use App\Entity\Role;
use App\Entity\User;
use App\Enum\RoleName;
use App\Repository\InvitationRepository;
use DateTimeImmutable;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use LogicException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class InvitationService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly InvitationRepository $invitationRepository,
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function inviteAdmin(string $email): ?string
    {
        return $this->entityManager->wrapInTransaction(function () use ($email): ?string {
            $role = $this->entityManager->getRepository(Role::class)->findOneBy(['name' => RoleName::ADMIN->value])
                ?? throw new LogicException('Missing admin role');

            $user = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
            if ($user === null) {
                $user = (new User())->setRole($role)->setEmail($email);
                $this->entityManager->persist($user);
            } else {
                $this->entityManager->refresh($user, LockMode::PESSIMISTIC_WRITE);
                if ($user->getPassword() !== null || $user->getRole() !== $role) {
                    return null;
                }

                foreach ($this->invitationRepository->findBy(['user' => $user, 'usedAt' => null]) as $invitation) {
                    if ($invitation->canBeAccepted()) {
                        return null;
                    }
                }
            }

            return $this->createInvitation($user);
        });
    }

    public function createInvitation(User $user): string
    {
        $token = bin2hex(random_bytes(32));
        $now = new DateTimeImmutable();

        $invitation = new Invitation();
        $invitation->setUser($user);
        $invitation->setTokenHash(hash('sha256', $token));
        $invitation->setCreatedAt($now);
        $invitation->setExpiresAt($now->modify('+24 hours'));

        $this->invitationRepository->save($invitation);

        return $token;
    }

    public function validateToken(string $token): ?Invitation
    {
        $invitation = $this->invitationRepository->findOneBy([
            'tokenHash' => hash('sha256', $token),
        ]);

        return $invitation?->canBeAccepted() ? $invitation : null;
    }

    public function acceptInvitation(
        string $token,
        string $plainPassword
    ): bool {
        return $this->invitationRepository->consumeToken(
            hash('sha256', $token),
            function (User $user) use ($plainPassword): void {
                $user->setPassword(
                    $this->passwordHasher->hashPassword(
                        $user,
                        $plainPassword
                    )
                );
            }
        );
    }
}
