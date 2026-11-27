<?php

namespace App\Controller;

use App\Entity\Consulta;
use App\Entity\Obra;
use App\Repository\ObraRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GaleriaController extends AbstractController
{
    #[Route('/', name: 'app_inicio')]
    public function inicio(ObraRepository $obraRepository): Response
    {
        $destacadas = $obraRepository->findBy(['destacada' => true], ['id' => 'DESC'], 6);
        if (empty($destacadas)) {
            $destacadas = $obraRepository->findBy([], ['id' => 'DESC'], 6);
        }

        return $this->render('galeria/inicio.html.twig', [
            'destacadas' => $destacadas,
        ]);
    }

    #[Route('/obras', name: 'app_obras')]
    public function obras(Request $request, ObraRepository $obraRepository): Response
    {
        $estado = $request->query->get('estado');
        $criterios = $estado ? ['estado' => $estado] : [];
        $obras = $obraRepository->findBy($criterios, ['id' => 'DESC']);

        return $this->render('galeria/obras.html.twig', [
            'obras' => $obras,
            'estadoActual' => $estado,
        ]);
    }

    #[Route('/obra/{id}', name: 'app_obra_detalle', requirements: ['id' => '\d+'])]
    public function detalle(Obra $obra, Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $consulta = new Consulta();
            $consulta->setObra($obra);
            $consulta->setNombre(trim((string) $request->request->get('nombre')));
            $consulta->setEmail(trim((string) $request->request->get('email')));
            $consulta->setTelefono(trim((string) $request->request->get('telefono')) ?: null);
            $consulta->setMensaje(trim((string) $request->request->get('mensaje')));

            $em->persist($consulta);
            $em->flush();

            $this->addFlash('success', 'Hemos recibido tu consulta sobre "' . $obra->getTitulo() . '". La artista te responderá muy pronto.');

            return $this->redirectToRoute('app_obra_detalle', ['id' => $obra->getId()]);
        }

        return $this->render('galeria/detalle.html.twig', [
            'obra' => $obra,
        ]);
    }

    #[Route('/biografia', name: 'app_biografia')]
    public function biografia(): Response
    {
        return $this->render('galeria/biografia.html.twig');
    }

    #[Route('/contacto', name: 'app_contacto')]
    public function contacto(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $consulta = new Consulta();
            $consulta->setNombre(trim((string) $request->request->get('nombre')));
            $consulta->setEmail(trim((string) $request->request->get('email')));
            $consulta->setTelefono(trim((string) $request->request->get('telefono')) ?: null);
            $consulta->setMensaje(trim((string) $request->request->get('mensaje')));

            $em->persist($consulta);
            $em->flush();

            $this->addFlash('success', 'Tu mensaje se ha enviado correctamente. Gracias por contactar.');

            return $this->redirectToRoute('app_contacto');
        }

        return $this->render('galeria/contacto.html.twig');
    }
}
