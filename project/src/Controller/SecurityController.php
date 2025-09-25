<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    /**
     * This controller allow us to login
     *
     * @param AuthenticationUtils $authenticationUtils
     * @return Response
     */
    #[Route('/connexion', name: 'security.login', methods:['GET','POST'])]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $lastUsername = $authenticationUtils->getLastUsername();
        $error = $authenticationUtils->getLastAuthenticationError();
        
        return $this->render('pages/security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    /**
     * This controller allow us to logout 
     *
     * @return void
     */
    #[Route('/deconnexion', name:'security.logout', methods:'GET')]
    public function logout()
    {
        // Nothing to do
    }

    /**
     * This controller allow us to register 
     *
     * @param Request $request
     * @param EntityManagerInterface $manager
     * @return void
     */
    #[Route('/inscription', name:'security.registration', methods:['GET', 'POST'])]
    public function registration(Request $request , EntityManagerInterface $manager)
    {
        $user = new User();
        $user->setRoles(['ROLE_USER']);
        $form = $this->createForm(RegistrationType::class, $user);

        $form->handleRequest($request);
        
        if($form->isSubmitted()  && $form->isValid()) {
            $user = $form->getData();

            $this->addFlash('success', 'Votre compte a bien créé');

            $manager->persist($user);
            $manager->flush();
            return $this->redirectToRoute('security.login');
        }

        
        return $this->render('pages/security/registration.html.twig', ['form' => $form->createView()]);
    }
}