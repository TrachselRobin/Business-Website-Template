<?php

namespace App\Controller;

use App\Enum\InvitationFilter;
use App\Enum\RoleName;
use App\Repository\InvitationRepository;
use App\Repository\UserRepository;
use App\Service\InvitationService;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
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

    #[Route('/invitations', name: 'invite', methods: ['POST'])]
    #[IsCsrfTokenValid('invite_admin')]
    public function invite(
        Request $request,
        InvitationService $service,
        InvitationRepository $invitations,
    ): JsonResponse {
        $email = trim($request->request->getString('email'));
        if (strlen($email) > 180 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json([], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $token = $service->inviteAdmin($email);
        } catch (UniqueConstraintViolationException) {
            $token = null;
        }

        if ($token === null) {
            return $this->json([], Response::HTTP_CONFLICT);
        }

        $url = $this->generateUrl('app_invitation_accept', ['token' => $token], UrlGeneratorInterface::ABSOLUTE_URL);

        return $this->json([
            'url' => $url,
            'rows' => $this->renderView('admin/developer/_invitation_rows.html.twig', [
                'invitations' => $invitations->listByStatus(InvitationFilter::ACTIVE),
                'status' => InvitationFilter::ACTIVE,
            ]),
        ], Response::HTTP_CREATED, ['Cache-Control' => 'private, no-store']);
    }

    #[Route('/invitations/{id}/delete', name: 'delete_invitation', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsCsrfTokenValid('delete_invitation')]
    public function deleteInvitation(int $id, InvitationRepository $invitations): Response
    {
        if (!$invitations->deleteOpen($id)) {
            $this->addFlash('error', 'developer.closed');
        }

        return $this->redirectToRoute('developer_invitations');
    }
}
