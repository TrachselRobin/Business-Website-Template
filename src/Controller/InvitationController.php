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
    public function __construct(
        private InvitationService $invitationService
    )
    {
    }

    #[Route(
        '/invitation/{token}',
        name: 'app_invitation_accept',
        methods: ['GET', 'POST']
    )]
    public function accept(
        string  $token,
        Request $request
    ): Response
    {
        $invitation = $this->invitationService->validateToken($token);

        if ($invitation === null) {
            throw $this->createNotFoundException(
                'Invalid or expired invitation.'
            );
        }

        $form = $this->createForm(SetPasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();

            $success = $this->invitationService->acceptInvitation(
                $token,
                $plainPassword
            );

            if (!$success) {
                throw $this->createNotFoundException(
                    'Invalid or expired invitation.'
                );
            }

            $this->addFlash(
                'success',
                'Your account has been activated.'
            );

            return $this->redirectToRoute('app_login');
        }

        return $this->render('invitation/accept.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
