<?php

declare(strict_types=1);

use Greenter\Model\Client\Client;
use Greenter\Model\Company\Company;
use Greenter\Model\Company\Address;
use Greenter\Model\Sale\FormaPagos\FormaPagoContado;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\SaleDetail;
use Greenter\Model\Sale\Legend;
use Greenter\See;

require __DIR__.'/vendor/autoload.php';

/**@var $see See*/
$see = require __DIR__.'/config.php';

// Cliente
$client = new Client();
$client->setTipoDoc('6')
    ->setNumDoc('20000000001')
    ->setRazonSocial('EMPRESA X');

// Emisor
$address = new Address();
$address->setUbigeo('150101')
    ->setDepartamento('LIMA')
    ->setProvincia('LIMA')
    ->setDistrito('LIMA')
    ->setUrbanizacion('-')
    ->setDireccion('Av. Villa Nueva 221')
    ->setCodLocal('0000'); // Codigo de establecimiento asignado por SUNAT, 0000 de lo contrario.

$company = new Company();
$company->setRuc('20123456789')
    ->setRazonSocial('GREEN SAC')
    ->setNombreComercial('GREEN')
    ->setDomicilio($address);

// Venta
$invoice = (new Invoice())
    ->setTipoOperacion('0101') // Venta - Catalog. 51
    ->setTipoDoc('01') // Factura - Catalog. 01
    ->setSerie('F001')
    ->setCorrelativo('1')
    ->setFechaEmision(new DateTime('2020-08-24 13:05:00-05:00'))
    ->setFormaPago(new FormaPagoContado())
    ->setMoneda('PEN') // Sol - Catalog. 02
    ->setEmisor($company)
    ->setCliente($client)
    ->setTotalGravadas(100.00)
    ->setIgv(18.00)
    ->setTotalImpuestos(18.00)
    ->setValorVenta(100.00)
    ->setPrecioVenta(118.00)
    ->setTotal(118.00)
;

$item = (new SaleDetail())
    ->setCodigo('P001')
    ->setUnidad('NIU') // Unidad - Catalog. 03
    ->setCantidad(2)
    ->setDescripcion('PRODUCTO 1')
    ->setBaseIgv(100)
    ->setPorcentajeIgv(18.00) // 18%
    ->setIgv(18.00)
    ->setAfectacionIgv('10') // Gravado Op. Onerosa - Catalog. 07
    ->setTotalImpuestos(18.00)
    ->setValorVenta(100.00)
    ->setValorUnitario(50.00)
    ->setPrecioUnitario(59.00)
;

$legend = (new Legend())
    ->setCodigo('1000') // Monto en letras - Catalog. 52
    ->setValor('SON DOSCIENTOS TREINTA Y SEIS CON 00/100 SOLES');

$invoice->setItems([$item])
    ->setLeyendas([$legend]);

// Envío a SUNAT
$result = $see->send($invoice);

// Guardar XML firmado digitalmente.
file_put_contents($invoice->getName().'.xml',
    $see->getLastXml());

// Verificamos que la conexión con SUNAT fue exitosa.
if (!$result->isSuccess()) {
    // Mostrar error al conectarse a SUNAT.
    echo 'Codigo Error: '.$result->getError()->getCode();
    echo 'Mensaje Error: '.$result->getError()->getMessage();
    exit();
}

// Guardamos el CDR
file_put_contents('R-'.$invoice->getName().'.zip', $result->getCdrZip());

// CDR Resultado
$cdr = $result->getCdrResponse();

$code = (int)$cdr->getCode();

if ($code === 0) {
    echo 'ESTADO: ACEPTADA'.PHP_EOL;
} else if ($code >= 4000) {
    echo 'ESTADO: ACEPTADA CON OBSERVACIONES:'.PHP_EOL;
    var_dump($cdr->getNotes());
} else if ($code >= 2000 && $code <= 3999) {
    echo 'ESTADO: RECHAZADA'.PHP_EOL;
} else {
    /* Esto no debería darse */
    /*code: 0100 a 1999 */
    echo 'Excepción';
}

echo $cdr->getDescription().PHP_EOL;