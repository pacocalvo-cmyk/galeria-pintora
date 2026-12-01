<?php

namespace App\Controller\Admin;

use App\Entity\Consulta;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ConsultaCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Consulta::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setDefaultSort(['fecha' => 'DESC'])
            ->setSearchFields(['nombre', 'email']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->disable(Action::NEW, Action::EDIT)
            ->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id', 'Identificador')->hideOnForm();
        yield TextField::new('nombre', 'Cliente')->hideOnForm();
        yield TextField::new('email', 'Email')->hideOnForm();
        yield TextField::new('telefono', 'Teléfono')->hideOnIndex()->hideOnForm();
        yield DateTimeField::new('fecha', 'Recibida')->hideOnForm();
        yield AssociationField::new('obra', 'Obra relacionada')->hideOnForm();
        yield TextareaField::new('mensaje', 'Mensaje completo')->hideOnIndex()->hideOnForm();
    }
}
