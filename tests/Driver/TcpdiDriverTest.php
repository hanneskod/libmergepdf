<?php

declare(strict_types = 1);

namespace iio\libmergepdf\Driver;

use Com\Tecnick\Pdf\Tcpdf;
use iio\libmergepdf\Exception;
use iio\libmergepdf\Pages;
use iio\libmergepdf\Source\FileSource;
use iio\libmergepdf\Source\RawSource;

class TcpdiDriverTest extends \PHPUnit\Framework\TestCase
{
    public function testExceptionOnFailure()
    {
        $this->expectException(Exception::CLASS);
        (new TcpdiDriver)->merge(new RawSource('not-a-pdf'));
    }

    public function testMerge()
    {
        $files = __DIR__ . '/../../features/files';

        $created = (new TcpdiDriver)->merge(
            new FileSource("$files/1.4.pdf"),
            new FileSource("$files/1.7.pdf", new Pages('1'))
        );

        $pdf = new Tcpdf();
        $this->assertSame(4, $pdf->getSourcePageCount($pdf->setImportSourceData($created)));
    }
}
