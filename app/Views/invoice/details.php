<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fill Invoice Details</title>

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
    <h1>FILL THE DETAILS</h1>

    <div class="form">
        <div class="card">
            <?php if (session()->has('errors')): ?>
                <div class="errors">
                    <ul>
                        <?php foreach ((array) session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('details-store') ?>" method="post">
                <?= csrf_field() ?>

                <table>
                    <tr>
                        <td><label for="pn">Project Name</label></td>
                        <td><input type="text" id="pn" name="project_name" value="<?= esc(old('project_name')) ?>"
                                required></td>
                    </tr>

                    <tr>
                        <td><label for="pc">Project Code</label></td>
                        <td>
                            <input type="text" id="pc" name="project_code" value="<?= esc($nextProjectCode ?? '') ?>"
                                readonly style="background-color: offwhite; color: midgrey; cursor: not-allowed;">
                        </td>
                    </tr>

                    <tr>
                        <td><label for="ind">Invoice Date</label></td>
                        <td><input type="date" id="ind" name="invoice_date" value="<?= esc(old('invoice_date')) ?>"
                                required></td>
                    </tr>
                    <tr>
                        <td><label for="ad">Billing Address</label></td>
                        <td><input type="text" id="ad" name="billing_address" value="<?= esc(old('billing_address')) ?>"
                                required></td>
                    </tr>
                    <tr>
                        <td><label for="ph">Contact Phone</label></td>
                        <td><input type="tel" id="ph" name="contact_phone" value="<?= esc(old('contact_phone')) ?>"
                                required minlength="10" maxlength="10"></td>
                    </tr>
                    <tr>
                        <td><label for="em">Contact Email</label></td>
                        <td><input type="email" id="em" name="contact_email" value="<?= esc(old('contact_email')) ?>"
                                required></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <label>Services</label>
                            <div id="serviceRows">
                                <?php
                                $oldDescriptions = old('service_description');
                                $oldAmounts = old('service_amount');
                                if (!is_array($oldDescriptions) || $oldDescriptions === []) {
                                    $oldDescriptions = [''];
                                    $oldAmounts = [''];
                                }
                                ?>
                                <?php foreach ($oldDescriptions as $index => $oldDesc): ?>
                                    <div class="service-row">
                                        <input type="text" name="service_description[]" placeholder="Description of Service"
                                            value="<?= esc($oldDesc) ?>" required>
                                        <input type="number" step="any" inputmode="decimal" min="0" name="service_amount[]"
                                            placeholder="Amount" value="<?= esc($oldAmounts[$index] ?? '') ?>" required>
                                        <button type="button" class="btn-danger removeServiceBtn">Remove</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" id="addServiceBtn" class="btn-secondary">+ Add Service</button>
                        </td>
                    </tr>
                </table>

                <div class="actions">
                    <a href="<?= base_url('preview') ?>" class="print-btn">Preview Latest Invoice</a>
                    <a href="<?= base_url('history') ?>" class="print-btn">History</a>

                    <button type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const serviceRows = document.getElementById('serviceRows');
            const addServiceBtn = document.getElementById('addServiceBtn');

            function updateRemoveButtons() {
                const buttons = serviceRows.querySelectorAll('.removeServiceBtn');
                buttons.forEach((btn) => {
                    btn.disabled = buttons.length <= 1;
                });
            }

            addServiceBtn.addEventListener('click', () => {
                const row = document.createElement('div');
                row.className = 'service-row';
                row.innerHTML =
                    '<input type="text" name="service_description[]" placeholder="Description of Service" required>' +
                    '<input type="number" step="any" inputmode="decimal" min="0" name="service_amount[]" placeholder="Amount" required>' +
                    '<button type="button" class="btn-danger removeServiceBtn">Remove</button>';
                serviceRows.appendChild(row);
                updateRemoveButtons();
            });

            serviceRows.addEventListener('click', (event) => {
                if (event.target.classList.contains('removeServiceBtn') && serviceRows.children.length > 1) {
                    event.target.closest('.service-row').remove();
                    updateRemoveButtons();
                }
            });

            updateRemoveButtons();
        })();
    </script>
</body>

</html>