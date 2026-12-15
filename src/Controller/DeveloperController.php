<?php

namespace App\Controller;

use App\Enum\InvitationFilter;
use App\Enum\RoleName;
use App\Repository\InvitationRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/developer', name: 'developer_')]
#[IsGranted(RoleName::DEVELOPER->value)]
final class DeveloperController extends AbstractController
{
    #[Route('/users', name: 'users', methods: ['GET'])]
    public function users(UserRepository $users): Response
    {
        return $this->render('admin/developer/users.html.twig', [
            'users' => $users->listAccounts(),
        ]);
    }

    #[Route('/invitations', name: 'invitations', methods: ['GET'])]
    public function invitations(
        InvitationRepository $invitations,
        #[MapQueryParameter] InvitationFilter $status = InvitationFilter::ACTIVE,
    ): Response {
        return $this->render('admin/developer/invitations.html.twig', [
            'invitations' => $invitations->listByStatus($status),
            'status' => $status,
            'filters' => InvitationFilter::cases(),
        ]);
    }
}
