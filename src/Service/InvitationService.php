<?php

namespace App\Service;

use App\Entity\Invitation;
use App\Entity\User;
use App\Repository\InvitationRepository;
use DateTimeImmutable;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class InvitationService
{
    public function __construct(
        private readonly InvitationRepository        $invitationRepository,
        private readonly UserPasswordHasherInterface $passwordHasher
    )
    {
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

        if (
            $invitation === null ||
            $invitation->getUsedAt() !== null ||
            $invitation->getExpiresAt() <= new \DateTimeImmutable() ||
            $invitation->getUser()->getPassword() !== null
        ) {
            return null;
        }

        return $invitation;
    }

    public function acceptInvitation(
        string $token,
        string $plainPassword
    ): bool
    {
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
