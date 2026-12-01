<?php

namespace App\Form;

use App\Entity\Consulta;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ConsultaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre', TextType::class, ['label' => 'Nombre completo *', 'trim' => true])
            ->add('email', EmailType::class, ['label' => 'Correo electrónico *', 'trim' => true])
            ->add('telefono', TextType::class, ['label' => 'Teléfono (opcional)', 'required' => false, 'trim' => true, 'empty_data' => null])
            ->add('mensaje', TextareaType::class, ['label' => 'Mensaje *', 'trim' => true, 'attr' => ['rows' => 5]])
            ->add('website', TextType::class, [
                'mapped' => false,
                'required' => false,
                'label' => false,
                'attr' => [
                    'tabindex' => '-1',
                    'autocomplete' => 'off',
                    'aria-hidden' => 'true',
                    'style' => 'position:absolute;left:-10000px;width:1px;height:1px',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Consulta::class,
            'csrf_protection' => true,
            'csrf_token_id' => 'consulta',
        ]);
    }
}
