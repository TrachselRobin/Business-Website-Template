<?php

namespace App\Command;

use App\Entity\Role;
use App\Entity\User;
use App\Enum\RoleName;
use App\Repository\UserRepository;
use App\Service\InvitationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[AsCommand(
    name: 'app:create-developer',
    description: 'Creates a developer account with an invitation link',
)]
readonly class CreateDeveloperCommand
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserRepository         $userRepository,
        private InvitationService      $invitationService,
        private UrlGeneratorInterface  $urlGenerator
    )
    {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $email = trim((string)$io->ask('Developer email address'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('Invalid email address.');

            return Command::FAILURE;
        }

        if ($this->userRepository->findOneBy(['email' => $email])) {
            $io->error('A user with this email already exists.');

            return Command::FAILURE;
        }

        $role = $this->entityManager
            ->getRepository(Role::class)
            ->findOneBy(['name' => RoleName::DEVELOPER->value]);

        if ($role === null) {
            $io->error(RoleName::DEVELOPER->value . ' does not exist.');

            return Command::FAILURE;
        }

        $token = $this->entityManager->wrapInTransaction(
            function () use ($email, $role): string {
                $user = new User();
                $user->setEmail($email);
                $user->setRole($role);

                $this->entityManager->persist($user);

                return $this->invitationService
                    ->createInvitation($user);
            }
        );

        $url = $this->urlGenerator->generate(
            'app_invitation_accept',
            ['token' => $token],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        $io->success('Developer account created.');
        $io->writeln($url);
        $io->note('The invitation expires in 24 hours.');

        return Command::SUCCESS;
    }
}
