<?php

namespace App\Controller;

use App\Form\SetPasswordType;
use App\Service\InvitationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InvitationController extends AbstractController
{
    private const INVALID_INVITATION = 'Invalid or expired invitation.';

    #[Route('/invitation/{token}', name: 'app_invitation_accept', methods: ['GET', 'POST'])]
    public function accept(string $token, Request $request, InvitationService $invitations): Response
    {
        if ($invitations->validateToken($token) === null) {
            throw $this->createNotFoundException(self::INVALID_INVITATION);
        }

        $form = $this->createForm(SetPasswordType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('invitation/accept.html.twig', ['form' => $form->createView()]);
        }

        if (!$invitations->acceptInvitation($token, $form->get('plainPassword')->getData())) {
            throw $this->createNotFoundException(self::INVALID_INVITATION);
        }

        $this->addFlash('success', 'Your account has been activated.');

        return $this->redirectToRoute('app_login');
    }
}
