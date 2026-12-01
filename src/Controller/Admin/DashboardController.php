<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->redirectToRoute('admin_obra_index');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Estudio de Arte — Administración');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkTo(ObraCrudController::class, 'Obras y Cuadros', 'fas fa-palette');
        yield MenuItem::linkTo(ConsultaCrudController::class, 'Consultas de Clientes', 'fas fa-envelope');
        yield MenuItem::section('Navegación');
        yield MenuItem::linkToUrl('Ver web pública', 'fas fa-external-link-alt', '/');
        yield MenuItem::linkToLogout('Cerrar sesión', 'fas fa-sign-out-alt');
    }
}
