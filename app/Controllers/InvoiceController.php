<?php

namespace App\Controllers;
use App\Models\InvoiceModel;
use App\Models\ServiceModel;

class InvoiceController extends BaseController
{

    public function details()
    {
        return view('invoice/details');
    }

    public function detailsstore()
    {

        $invoice = new InvoiceModel();
        $service = new ServiceModel();

        $datatop = [

            'invoice_no' => $this->request->getPost('invoice_no'),
            'project_name' => $this->request->getPost('project_name'),
            'project_code' => $this->request->getPost('project_code'),
            'invoice_date' => $this->request->getPost('invoice_date'),
            'address' => $this->request->getPost('address'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
        ];

        $databottom = [

            'desof_service' => $this->request->getPost('desof_service'),
            'amount' => $this->request->getPost('amount'),


        ];

        $invoice->insert($datatop);
        $service->insert($databottom);

    }


    public function preview()
    {

        return view('invoice/invoice');

    }

}

?>