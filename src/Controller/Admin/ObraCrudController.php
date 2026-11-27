<?php

namespace App\Controller\Admin;

use App\Entity\Obra;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ObraCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Obra::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('titulo', 'Título de la obra');
        yield ImageField::new('imagen', 'Fotografía')
            ->setBasePath('uploads/obras')
            ->setUploadDir('public/uploads/obras')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setRequired(false);
        yield TextField::new('tecnica', 'Técnica (ej. Óleo sobre lienzo)');
        yield TextField::new('dimensiones', 'Dimensiones (ej. 80 x 60 cm)')->setRequired(false);
        yield IntegerField::new('anio', 'Año')->setRequired(false);
        yield MoneyField::new('precio', 'Precio (€)')->setCurrency('EUR')->setStoredAsCents(false)->setRequired(false);
        yield ChoiceField::new('estado', 'Estado')->setChoices([
            'Disponible' => 'disponible',
            'Reservada' => 'reservada',
            'Vendida' => 'vendida',
        ]);
        yield BooleanField::new('destacada', 'Destacar en portada');
        yield TextareaField::new('descripcion', 'Historia / Descripción')->hideOnIndex();
    }
}
