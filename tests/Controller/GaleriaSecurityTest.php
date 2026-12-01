<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class GaleriaSecurityTest extends WebTestCase
{
    public function testContactFormContainsCsrfTokenAndRejectsInvalidInput(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/contacto');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('input[name="consulta[_token]"]');

        $form = $crawler->selectButton('Enviar mensaje')->form([
            'consulta[nombre]' => str_repeat('N', 151),
            'consulta[email]' => 'no-es-un-email',
            'consulta[telefono]' => str_repeat('1', 51),
            'consulta[mensaje]' => '',
        ]);
        $client->submit($form);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Revisa los datos del formulario');
    }

    public function testAnonymousVisitorCannotOpenAdminDashboard(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin');

        self::assertResponseRedirects('/login');
    }

    public function testContactPostWithoutCsrfTokenIsRejected(): void
    {
        $client = static::createClient();
        $client->request('POST', '/contacto', [
            'consulta' => [
                'nombre' => 'Cliente',
                'email' => 'cliente@example.com',
                'telefono' => '',
                'mensaje' => 'Quisiera más información.',
                'website' => '',
            ],
        ]);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Revisa los datos del formulario');
    }
}
