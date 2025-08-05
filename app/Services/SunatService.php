<?php

namespace App\Services;

use Greenter\Model\Client\Client;
use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\Legend;
use Greenter\Model\Sale\SaleDetail;
use Greenter\See;
use Greenter\Ws\Services\SunatEndpoints;
use Luecano\NumeroALetras\NumeroALetras;

class SunatService
{
    public function getCertificate()
    {
        return file_get_contents(storage_path('fact/certificado.pem'));
    }

    public function getSee()
    {
        $see = new See();
        $see->setCertificate($this->getCertificate());
        $see->setService(SunatEndpoints::FE_BETA);
        $see->setClaveSOL(
            env('SUNAT_RUC'),
            env('SUNAT_USER'),
            env('SUNAT_PASSWORD')
        );

        return $see;
    }

    public function getInvoice($invoiceData)
    {
        $totalConIgv = $invoiceData->total;
        $valorVenta = round($totalConIgv / 1.18, 2);
        $igv = round($totalConIgv - $valorVenta, 2);

        $invoice = (new Invoice())
            ->setUblVersion('2.1')
            ->setTipoOperacion('0101')
            ->setTipoDoc('03')
            ->setSerie('B001')
            ->setCorrelativo($invoiceData->correlative ?? '0001')
            ->setFechaEmision($invoiceData->created_at ?? now())
            ->setTipoMoneda('PEN')
            ->setCompany($this->getCompany($invoiceData))
            ->setClient($this->getClient($invoiceData))
            ->setDetails($this->getDetails($invoiceData))
            ->setMtoOperGravadas($valorVenta)
            ->setMtoIGV($igv)
            ->setTotalImpuestos($igv)
            ->setValorVenta($valorVenta)
            ->setSubTotal($totalConIgv)
            ->setMtoImpVenta($totalConIgv)
            ->setLegends([$this->getLegend($invoiceData)]);

        return $invoice;
    }

    public function getClient($invoiceData)
    {
        return (new Client())
            ->setTipoDoc('1')
            ->setNumDoc($invoiceData->user->dni ?? '00000000')
            ->setRznSocial($invoiceData->user->name ?? 'Persona de Prueba');
    }

    public function getCompany($invoiceData)
    {
        return (new Company())
            ->setRuc($invoiceData->restaurant->ruc)
            ->setRazonSocial($invoiceData->restaurant->name ?? 'Empresa de Prueba')
            ->setAddress(
                (new Address())
                    ->setUbigueo('150101')
                    ->setDepartamento('Lima')
                    ->setProvincia('Lima')
                    ->setDistrito('Lima')
                    ->setDireccion($invoiceData->restaurant->address)
            );
    }

    public function getDetails($invoiceData)
    {
        $details = [];
        foreach ($invoiceData->details as $detail) {
            $precioUnitarioConIgv = $detail->unit_price;
            $valorUnitarioSinIgv = round($precioUnitarioConIgv / 1.18, 2);
            $totalSinIgv = round($valorUnitarioSinIgv * $detail->quantity, 2);

            $details[] = (new SaleDetail())
                ->setCodProducto($detail->dish->code ?? '001')
                ->setUnidad('NIU')
                ->setCantidad($detail->quantity ?? 1)
                ->setDescripcion($detail->dish->description)
                ->setMtoBaseIgv($totalSinIgv)
                ->setPorcentajeIgv(18.00)
                ->setIgv(round($totalSinIgv * 0.18, 2))
                ->setTipAfeIgv('10')
                ->setTotalImpuestos(round($totalSinIgv * 0.18, 2))
                ->setMtoValorVenta($totalSinIgv)
                ->setMtoValorUnitario($valorUnitarioSinIgv)
                ->setMtoPrecioUnitario($precioUnitarioConIgv);
        }
        return $details;
    }

    public function getLegend($invoiceData)
    {
        $formatter = new NumeroALetras();
        return (new Legend())
            ->setCode('1000')
            ->setValue($formatter->toInvoice($invoiceData->total, 2, 'SOLES'));
    }
}
