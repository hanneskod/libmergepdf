<?php

declare(strict_types = 1);

namespace iio\libmergepdf\Driver;

use Com\Tecnick\Pdf\Tcpdf;
use iio\libmergepdf\Exception;
use iio\libmergepdf\Source\SourceInterface;

/**
 * Merges using tecnickcom/tc-lib-pdf. The name is kept for backwards compatibility.
 */
final class TcpdiDriver implements DriverInterface
{
    public function __construct()
    {
        if (!class_exists(Tcpdf::class)) {
            throw new \LogicException('TcpdiDriver requires tecnickcom/tc-lib-pdf, run: composer require tecnickcom/tc-lib-pdf');
        }
    }

    public function merge(SourceInterface ...$sources): string
    {
        $sourceName = '';

        try {
            $pdf = new Tcpdf();

            foreach ($sources as $source) {
                $sourceName = $source->getName();
                $sourceId = $pdf->setImportSourceData($source->getContents());
                $pdf->appendDocument($sourceId, $source->getPages()->getPageNumbers() ?: null);
            }

            return $pdf->getOutPDFString();
        } catch (\Exception $e) {
            throw new Exception("'{$e->getMessage()}' in '$sourceName'", 0, $e);
        }
    }
}
