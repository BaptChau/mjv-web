<?php

namespace App\Form;

use App\Entity\Contact;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('identity', TextType::class, [
                'label' => 'Votre nom',
                'empty_data' => '',
                'constraints' => [new NotBlank(message: 'Indiquez votre nom.')],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Votre email',
                'empty_data' => '',
                'constraints' => [
                    new NotBlank(message: 'Indiquez votre email.'),
                    new Email(message: 'Cet email n’est pas valide.'),
                ],
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Votre message',
                'empty_data' => '',
                'constraints' => [new NotBlank(message: 'Écrivez votre message.')],
            ])
            ->add('send', SubmitType::class, [
                'label' => 'Envoyer',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contact::class,
        ]);
    }
}
