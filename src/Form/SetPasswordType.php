<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class SetPasswordType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array                $options
    ): void
    {
        $builder->add('plainPassword', RepeatedType::class, [
            'type' => PasswordType::class,
            'mapped' => false,
            'required' => true,
            'invalid_message' => 'invitation.password_mismatch',

            'first_options' => [
                'label' => 'invitation.password',
                'attr' => ['autocomplete' => 'new-password'],
            ],

            'second_options' => [
                'label' => 'invitation.repeat_password',
                'attr' => ['autocomplete' => 'new-password'],
            ],

            'constraints' => [
                new Assert\NotBlank(
                    message: 'invitation.password_required'
                ),
                new Assert\Length(
                    min: 12,
                    max: 4096,
                    minMessage: 'invitation.password_too_short',
                    maxMessage: 'invitation.password_too_long'
                ),
            ],
        ]);
    }

    public function configureOptions(
        OptionsResolver $resolver
    ): void
    {
        $resolver->setDefaults([
            'csrf_protection' => true,
        ]);
    }
}
