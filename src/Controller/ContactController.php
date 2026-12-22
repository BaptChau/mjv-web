<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use App\RateLimiter\SubmissionLimiter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Routing\Attribute\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact', methods: [Request::METHOD_GET, Request::METHOD_POST])]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        SubmissionLimiter $submissionLimiter,
        RateLimiterFactoryInterface $contactFormLimiter,
    ): Response {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($refusal = $submissionLimiter->consume($contactFormLimiter, $request)) {
                // Rendered right below, in this same request.
                $this->addFlash('error', $refusal->getMessage());

                return $this->render('contact/index.html.twig', [
                    'form' => $form->createView(),
                ], $refusal->createResponse());
            }

            $em->persist($contact);
            $em->flush();
            $this->addFlash('success', 'Votre demande de contact a bien été transmise à nos équipes.');
            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
