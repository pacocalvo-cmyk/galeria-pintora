<?php

namespace App\Controller;

use App\Entity\Consulta;
use App\Entity\Obra;
use App\Form\ConsultaType;
use App\Repository\ObraRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;

class GaleriaController extends AbstractController
{
    #[Route('/', name: 'app_inicio')]
    public function inicio(ObraRepository $obraRepository): Response
    {
        $destacadas = $obraRepository->findDestacadasDisponibles();
        if (empty($destacadas)) {
            $destacadas = $obraRepository->findDisponiblesRecientes();
        }

        return $this->render('galeria/inicio.html.twig', [
            'destacadas' => $destacadas,
        ]);
    }

    #[Route('/obras', name: 'app_obras')]
    public function obras(Request $request, ObraRepository $obraRepository): Response
    {
        $estado = $request->query->get('estado');
        if ($estado !== null && !in_array($estado, ['disponible', 'reservada', 'vendida'], true)) {
            throw new BadRequestHttpException('El estado solicitado no es válido.');
        }
        $obras = $obraRepository->findByEstado($estado);

        return $this->render('galeria/obras.html.twig', [
            'obras' => $obras,
            'estadoActual' => $estado,
        ]);
    }

    #[Route('/obra/{id}', name: 'app_obra_detalle', requirements: ['id' => '\d+'])]
    public function detalle(Obra $obra, Request $request, EntityManagerInterface $em): Response
    {
        $form = null;
        if ($obra->getEstado() !== 'vendida') {
            $consulta = new Consulta();
            $consulta->setObra($obra);
            $form = $this->createForm(ConsultaType::class, $consulta);
            $form->handleRequest($request);

            if ($form->isSubmitted()) {
                if ((string) $form->get('website')->getData() !== '') {
                    return $this->redirectToRoute('app_obra_detalle', ['id' => $obra->getId()]);
                }
                if ($form->isValid()) {
                    $em->persist($consulta);
                    $em->flush();
                    $this->addFlash('success', 'Hemos recibido tu consulta sobre "' . $obra->getTitulo() . '". La artista te responderá muy pronto.');

                    return $this->redirectToRoute('app_obra_detalle', ['id' => $obra->getId()]);
                }
                $this->addFlash('error', 'Revisa los datos del formulario antes de enviarlo.');
            }
        } elseif ($request->isMethod('POST')) {
            $this->addFlash('error', 'Esta obra ya está vendida y no admite solicitudes de reserva.');

            return $this->redirectToRoute('app_obra_detalle', ['id' => $obra->getId()]);
        }

        return $this->render('galeria/detalle.html.twig', [
            'obra' => $obra,
            'form' => $form?->createView(),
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
        $consulta = new Consulta();
        $form = $this->createForm(ConsultaType::class, $consulta);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if ((string) $form->get('website')->getData() !== '') {
                return $this->redirectToRoute('app_contacto');
            }
            if ($form->isValid()) {
                $em->persist($consulta);
                $em->flush();
                $this->addFlash('success', 'Tu mensaje se ha enviado correctamente. Gracias por contactar.');

                return $this->redirectToRoute('app_contacto');
            }
            $this->addFlash('error', 'Revisa los datos del formulario antes de enviarlo.');
        }

        return $this->render('galeria/contacto.html.twig', ['form' => $form->createView()]);
    }
}
