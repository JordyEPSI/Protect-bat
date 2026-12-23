<?php
namespace App\Form;

use App\Entity\DemandeDevis;
use App\Entity\Prestation;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\Count;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Regex;

final class DemandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom et prénom',
                'attr' => ['autocomplete' => 'name', 'maxlength' => 100],
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-mail',
                'attr' => ['autocomplete' => 'email'],
                'constraints' => [new Length(max: 180)],
            ])
            ->add('telephone', TelType::class, [
                'label' => 'Téléphone',
                'attr' => ['autocomplete' => 'tel'],
                'constraints' => [new Regex(pattern: '/^[0-9+().\s-]{6,20}$/', message: 'Numéro de téléphone invalide.')],
            ])
            ->add('ville', TextType::class, [
                'label' => 'Ville',
                'attr' => ['maxlength' => 100],
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse du chantier',
                'required' => false,
                'constraints' => [new Length(max: 255)],
            ])
            ->add('prestations', EntityType::class, [
                'label' => 'Prestations concernées',
                'class' => Prestation::class,
                'choice_label' => 'titre',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'mapped' => false,
                'query_builder' => fn (EntityRepository $er) => $er->createQueryBuilder('p')
                    ->where('p.publie = true')
                    ->orderBy('p.ordre', 'ASC'),
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Votre message',
                'required' => false,
                'constraints' => [new Length(max: 5000)],
            ])
            ->add('piecesJointes', FileType::class, [
                'label' => 'Photos ou documents (facultatif)',
                'mapped' => false,
                'required' => false,
                'multiple' => true,
                'constraints' => [
                    new Count(max: 3, maxMessage: '3 fichiers maximum.'),
                    new All([new File(
                        maxSize: '5Mi',
                        maxSizeMessage: 'Fichier trop lourd (5 Mo maximum).',
                        mimeTypes: ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Formats acceptés : PDF, JPG, PNG, WebP.',
                    )]),
                ],
            ])
            ->add('consentementRGPD', CheckboxType::class, [
                'label' => "J'accepte que mes données soient utilisées pour répondre à ma demande.",
            ])
            ->add('siteWeb', TextType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'tabindex' => '-1',
                    'autocomplete' => 'off',
                    'aria-hidden' => 'true',
                    'style' => 'position:absolute;left:-9999px',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => DemandeDevis::class]);
    }

    public function getBlockPrefix(): string
    {
        return 'demande';
    }
}