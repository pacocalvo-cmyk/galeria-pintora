<?php

namespace App\Tests\Entity;

use App\Entity\Consulta;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ConsultaValidationTest extends KernelTestCase
{
    public function testValidConsultaPassesServerValidation(): void
    {
        self::bootKernel();
        $consulta = (new Consulta())
            ->setNombre('Cliente')
            ->setEmail('cliente@example.com')
            ->setTelefono(null)
            ->setMensaje('Quisiera más información.');

        $violations = static::getContainer()->get('validator')->validate($consulta);

        self::assertCount(0, $violations);
    }

    public function testInvalidConsultaIsRejected(): void
    {
        self::bootKernel();
        $consulta = (new Consulta())
            ->setNombre(str_repeat('a', 151))
            ->setEmail('no-es-un-email')
            ->setTelefono(str_repeat('1', 51))
            ->setMensaje('');

        $violations = static::getContainer()->get('validator')->validate($consulta);

        self::assertGreaterThanOrEqual(4, $violations->count());
    }
}
