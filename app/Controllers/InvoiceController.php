<?php

namespace App\Controllers;

use App\Models\InvoiceModel;
use App\Models\ServiceModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;
use Dompdf\Dompdf;
use Dompdf\Options;


class InvoiceController extends BaseController
{
    public function details()
    {
        $invoiceModel = new InvoiceModel();
        $lastInvoice = $invoiceModel->selectMax('invoice_no')->first();
        $nextInvoiceNo = ((int) ($lastInvoice['invoice_no'] ?? 0)) + 1;

        $nextProjectCode = 'SE-PRJ-' . str_pad((string) $nextInvoiceNo, 4, '0', STR_PAD_LEFT);

        return view('invoice/details', [
            'nextProjectCode' => $nextProjectCode,
        ]);
    }

    public function detailsstore()
    {
        $rules = [
            'project_name' => 'required|alpha_space|min_length[1]|max_length[100]',
            'invoice_date' => 'required|valid_date[Y-m-d]',
            'billing_address' => 'required|max_length[250]',
            'contact_phone' => 'required|min_length[10]|max_length[10]',
            'contact_email' => 'required|valid_email|max_length[150]',
            'service_description.*' => 'required|string|min_length[1]|max_length[500]',
            'service_amount.*' => 'required|decimal|greater_than[0]'

        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $serviceItems = $this->extractServiceItems();
        if ($serviceItems === []) {
            return redirect()->back()->withInput()->with('errors', [
                'services' => 'Please provide at least one service description and a valid non-negative amount.',
            ]);
        }

        $invoiceData = [
            'project_name' => trim((string) $this->request->getPost('project_name')),
            'invoice_date' => trim((string) $this->request->getPost('invoice_date')),
            'billing_address' => trim((string) $this->request->getPost('billing_address')),
            'contact_phone' => trim((string) $this->request->getPost('contact_phone')),
            'contact_email' => trim((string) $this->request->getPost('contact_email')),
        ];

        $db = Database::connect();
        $invoiceModel = new InvoiceModel($db);
        $serviceModel = new ServiceModel($db);

        $db->transBegin();

        $inserted = $invoiceModel->insert($invoiceData);
        $invoiceNo = (int) $invoiceModel->getInsertID();

        if (!$inserted || $invoiceNo <= 0) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('errors', [
                'database' => 'Failed to save invoice details. Please try again.',
            ]);
        }

        $projectCode = 'SE-PRJ-' . str_pad((string) $invoiceNo, 4, '0', STR_PAD_LEFT);
        $codeUpdated = $invoiceModel->update($invoiceNo, [
            'project_code' => $projectCode,
        ]);

        if (!$codeUpdated) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', [
                'database' => 'Failed to generate project code. Please try again.',
            ]);
        }

        foreach ($serviceItems as $item) {
            $serviceInserted = $serviceModel->insert([
                'invoice_no' => $invoiceNo,
                'service_description' => $item['service_description'],
                'service_amount' => $item['service_amount'],
            ]);

            if (!$serviceInserted) {
                $db->transRollback();

                return redirect()->back()->withInput()->with('errors', [
                    'database' => 'Failed to save service items. Please try again.',
                ]);
            }
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('errors', [
                'database' => 'Transaction failed while saving invoice.',
            ]);
        }

        $db->transCommit();


        return redirect()->to(base_url('preview/' . $invoiceNo));
    }

    public function preview(?int $invoiceNo = null)
    {
        $invoiceModel = new InvoiceModel();
        $serviceModel = new ServiceModel();

        $invoice = $invoiceNo !== null
            ? $invoiceModel->find($invoiceNo)
            : $invoiceModel->orderBy('invoice_no', 'DESC')->first();

        if (!$invoice) {
            if ($invoiceNo !== null) {
                throw PageNotFoundException::forPageNotFound("Invoice #{$invoiceNo} not found.");
            }

            return redirect()->to(base_url('details'))->with('errors', [
                'preview' => 'No invoices found. Please create an invoice first.',
            ]);
        }

        $services = $serviceModel
            ->where('invoice_no', $invoice['invoice_no'])
            ->orderBy('service_no', 'ASC')
            ->findAll();

        $subtotal = 0.0;
        foreach ($services as $service) {
            $subtotal += (float) $service['service_amount'];
        }

        $tax = 0.0;
        $grandTotal = $subtotal + $tax;

        return view('invoice/invoice', [
            'invoice' => $invoice,
            'services' => $services,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'grand_total' => $grandTotal,
        ]);
    }


    private function extractServiceItems(): array
    {
        $descriptions = $this->request->getPost('service_description');
        $amounts = $this->request->getPost('service_amount');

        if (!is_array($descriptions)) {
            $descriptions = [$descriptions];
        }
        if (!is_array($amounts)) {
            $amounts = [$amounts];
        }

        $items = [];
        $count = max(count($descriptions), count($amounts));

        for ($i = 0; $i < $count; $i++) {
            $description = trim((string) ($descriptions[$i] ?? ''));
            $rawAmount = trim((string) ($amounts[$i] ?? ''));

            if ($description === '' && $rawAmount === '') {
                continue;
            }

            if ($description === '' || !is_numeric($rawAmount) || (float) $rawAmount < 0) {
                return [];
            }

            $items[] = [
                'service_description' => mb_substr($description, 0, 300),
                'service_amount' => number_format((float) $rawAmount, 2, '.', ''),
            ];
        }

        return $items;
    }

    public function history()
    {
        $invoiceModel = new InvoiceModel();

        $data['invoiceModel'] = $invoiceModel->findAll();

        return view('invoice/history', $data);
    }

    public function delete($id)
    {
        $invoiceModel = new InvoiceModel();

        $invoiceModel->delete($id);

        return redirect()->to(base_url('history'));

    }

    public function download($id)
    {

        $invoiceModel = new InvoiceModel();
        $serviceModel = new ServiceModel();


        $invoice = $invoiceModel->find($id);

        if (!$invoice) {
            throw new PageNotFoundException(
                'Invoice not found'
            );
        }


        $services = $serviceModel
            ->where('invoice_no', $id)
            ->findAll();

        $subtotal = 0.0;
        foreach ($services as $service) {
            $subtotal += (float) $service['service_amount'];
        }

        $tax = 0.0;
        $grandTotal = $subtotal + $tax;


        $data = [
            'invoice' => $invoice,
            'services' => $services,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'grand_total' => $grandTotal,
        ];


        $html = view('invoice/invoice', $data);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', true);



        $dompdf = new Dompdf($options);


        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');


        $dompdf->render();


        $dompdf->stream(
            'Invoice_' . $id . '.pdf',
            ['Attachment' => true]
        );
    }
}