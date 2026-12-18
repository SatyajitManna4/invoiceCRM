<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Suropriyo Enterprise Invoice</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
            color: #333;
        }

        .invoice {
            width: 850px;
            max-width: 100%;
            min-height: 800px;
            background: white;
            margin: auto;
            padding: 25px;
        }

        /* HEADER */

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #dce4f5;
            border: 1px solid #a9b8d5;
            padding: 15px;
            gap: 10px;
        }

        .company h2 {
            color: #24476e;
            font-size: 17px;
            margin: 0 0 5px;
        }

        .company p {
            font-size: 10px;
            margin: 4px 0;
        }

        .invoice-title {
            text-align: right;
            color: #24476e;
        }

        .invoice-title h1 {
            margin: 0;
            font-size: 23px;
        }

        .invoice-title p {
            font-size: 10px;
            margin: 4px 0;
        }


        /* TABLE */

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        td,
        th {
            border: 1px solid #999;
            padding: 10px;
            font-size: 12px;
        }


        /* BILLING SECTION */

        .heading {
            background: #24557d;
            color: white;
            font-weight: bold;
            text-align: left;
        }

        .billing td {
            height: 100px;
            vertical-align: top;
        }


        /* PROJECT BILLING */

        .section-title {
            color: #24476e;
            font-size: 13px;
            font-weight: bold;
            margin-top: 20px;
        }

        .services th {
            background: #24557d;
            color: white;
        }

        .services tr:nth-child(even) {
            background: #f0f2f7;
        }

        .services td {
            padding: 10px;
        }


        /* TOTAL */

        .right {
            text-align: right;
        }

        .subtotal {
            background: #dce4f5;
            font-weight: bold;
        }

        .tax {
            background: #f5f5f5;
        }

        .grand-total {
            background: #24557d;
            color: white;
            font-weight: bold;
        }

        .grand-total td {
            padding: 13px;
        }


        /* PRINT BUTTON */

        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 12px 25px;
            background: #24557d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }


        /* PRINT SETTINGS */

        @page {
            size: A4;
            margin: 10mm;
        }

        @media print {

            body {
                background: white;
                padding: 0;
            }

            .invoice {
                width: 100%;
                min-height: 0;
                margin: 0;
                padding: 0;
            }

            .print-btn {
                display: none;
            }

        }
    </style>

</head>


<body>


    <div class="invoice">


        <!-- COMPANY HEADER -->

        <div class="header">

            <div class="company">

                <h2>SUROPRIYO ENTERPRISE (OPC) PVT.LTD</h2>

                <p>Howrah, West Bengal, India</p>

                <p>
                    Phone: +919073791288 |
                    Email: support@suropriyo.in
                </p>

                <p>
                    Website:
                    <a href="https://www.suropriyo.in">
                        www.suropriyo.in
                    </a>
                </p>

            </div>


            <div class="invoice-title">

                <h1>INVOICE</h1>

                <p>Original for Recipient</p>

            </div>

        </div>

        <!-- INVOICE DETAILS -->

        <table>

            <tr>

                <td><b>Invoice No.</b></td>

                <td>
                    <?= esc($invoice['invoice_no']) ?>
                </td>

                <td><b>Invoice Date</b></td>

                <td>
                    <?= esc($invoice['invoice_date']) ?>
                </td>

            </tr>


            <tr>

                <td><b>Project Name</b></td>

                <td colspan="3">
                    <?= esc($invoice['project_name']) ?>
                </td>

            </tr>


            <tr>

                <td><b>Project Code</b></td>

                <td colspan="3">
                    <?= esc($invoice['project_code']) ?>
                </td>

            </tr>

        </table>



        <!-- BILLING DETAILS -->

        <table class="billing">

            <tr class="heading">

                <td>BILL TO</td>

                <td>PROJECT CONTACT / SHIP TO</td>

            </tr>


            <tr>

                <td>

                    <b>Address:</b>

                    <br><br>

                    <?= esc($invoice['address']) ?>

                </td>


                <td>

                    <b>Phone:</b>

                    <?= esc($invoice['phone']) ?>

                    <br><br>

                    <b>Email:</b>

                    <?= esc($invoice['email']) ?>

                </td>

            </tr>

        </table>



        <!-- PROJECT BILLING DETAILS -->

        <h4 class="section-title">

            PROJECT BILLING DETAILS

        </h4>



        <table class="services">

            <thead>

                <tr>

                    <th width="10%">S.No</th>

                    <th>Description of Services</th>

                    <th width="25%">Amount (₹)</th>

                </tr>

            </thead>


            <tbody>

                <?php foreach ($services as $key => $service): ?>

                    <tr>

                        <td>
                            <?= $key + 1 ?>
                        </td>


                        <td>
                            <?= esc($service['desof_service']) ?>
                        </td>


                        <td class="right">

                            <?= number_format((float) $amounts[$key], 2) ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>



            <!-- TOTAL CALCULATION -->

            <tfoot>

                <tr class="subtotal">

                    <td colspan="2" class="right">

                        Sub Total

                    </td>

                    <td class="right">

                        ₹ <?= number_format($subtotal, 2) ?>

                    </td>

                </tr>


                <tr class="tax">

                    <td colspan="2" class="right">

                        Tax / GST

                    </td>

                    <td class="right">

                        ₹ <?= number_format($tax, 2) ?>

                    </td>

                </tr>


                <tr class="grand-total">

                    <td colspan="2" class="right">

                        GRAND TOTAL (₹)

                    </td>

                    <td class="right">

                        ₹ <?= number_format($grand_total, 2) ?>

                    </td>

                </tr>

            </tfoot>

        </table>


    </div>



    <!-- PRINT BUTTON -->

    <button class="print-btn" onclick="window.print()">

        Print / Save PDF

    </button>


</body>

</html>