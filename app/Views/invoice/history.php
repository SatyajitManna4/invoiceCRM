<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>History</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
        }

        h1 {
            text-align: center;
            color: #24476e;
            margin-bottom: 20px;
        }

        .form {
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .card {
            background-color: #dce4f5;
            border: 1px solid #a9b8d5;
            border-radius: 6px;
            padding: 20px 25px;
            width: 100%;
            max-width: 650px;
        }

        .errors {
            background: #fdecea;
            border: 1px solid #f5c2c7;
            color: #842029;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .errors ul {
            margin: 0;
            padding-left: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px 6px;
            vertical-align: middle;
        }

        input[type="text"],
        input[type="date"],
        input[type="email"],
        input[type="tel"],
        input[type="number"] {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #99a9c4;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .service-row {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
            align-items: center;
        }

        .service-row input[name="service_description[]"] {
            flex: 2;
        }

        .service-row input[name="service_amount[]"] {
            flex: 1;
        }

        button {
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            background: #24557d;
            color: #fff;
        }

        .btn-secondary {
            background: #4a6b8a;
        }

        .btn-danger {
            background: #b02a37;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
        }

        .table th {
            white-space: nowrap;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            background-color: #1e293b;
            color: #ffffff;
            vertical-align: middle;
        }

        .print-btn {
            display: inline-block;
            margin: 0 6px;
            padding: 8px 14px;
            background: #24557d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>


    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>PROJECT NAME</th>
                        <th>PROJECT CODE</th>
                        <th>PHONE</th>
                        <th>EMAIL</th>
                        <th>ACTION</th>

                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($invoiceModel as $invoice): ?>

                        <tr style="cursor:pointer"
                            onclick="window.location='<?= base_url('preview/' . esc($invoice['invoice_no'], 'url')) ?>'">
                            <td><?= esc($invoice['project_name']) ?></td>
                            <td><?= esc($invoice['project_code']) ?></td>
                            <td><?= esc($invoice['contact_phone']) ?></td>
                            <td><?= esc($invoice['contact_email']) ?></td>
                            <td>
                                <form action="<?= base_url('history/delete/' . $invoice['invoice_no']) ?>" method="POST">
                                    <?= csrf_field() ?>

                                    <button class="btn-danger">DELETE</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table><br>

            <a href="<?= base_url('details') ?>" class="print-btn">back</a>

</body>

</html>