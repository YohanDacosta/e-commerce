<?php

namespace App\Controller\Auth;

use App\Service\UserService;
use App\Service\MailerService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class AuthController extends AbstractController
{
    public function __construct(
        private UserService $userService,
        private MailerService $mailerService,
    )
    {}

    #[Route('/', name: 'login')]
    public function index(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            if ($this->isGranted('ROLE_ADMIN')) {
                return $this->redirect('admin/product');
            }
        }
        return $this->render('auth/login.html.twig', [
            'controller_name' => 'AuthController',
            'error' => $authenticationUtils->getLastAuthenticationError(),
            'last_username' => $authenticationUtils->getLastUsername(),
        ]);
    }

    #[Route('/logout', name: 'logout')]
    public function logout()
    {
        throw new \Exception('Will be intercepted before getting here');
    }

    #[Route('/email/activate', name: 'email_activate', methods: ['GET'])]
    public function activateEmail(Request $request)
    {

        $user = $this->userService->activateEmail($request->query->get('token'));
        $email = $request->query->get('email');

        if (!$user) {
            $this->mailerService->sendEmail(
                $email,
                'Thanks for activate your account!',
                'auth/emails/email_activated_errors.html.twig',
            );
        } else {
            $this->mailerService->sendEmail(
                $user->getEmail(),
                'Thanks for activate your account!',
                'auth/emails/email_activate.html.twig',
                $context = [
                    'user' => $user,
                ]
            );
        }
        return $this->redirect('https://www.google.com');
    }
}
