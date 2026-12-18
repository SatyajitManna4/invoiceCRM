<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>

    <style>
        .form {
            border: none;
            /* background-color: skyblue; */
            display: flex;
            justify-content: center;
            height: 100vh;
            align-items: center;

        }

        table {
            border-collapse: separate;
            border-radius: 4px;
            background-color: skyblue;

        }

        td {
            padding: 10px;
        }
    </style>

</head>

<body>

    <h1>FILL THE DETAIILS</h1>

    <div class="form">

        <form action="<?= base_url('details-store') ?>" method="post">


            <table>
                <tr>
                    <td><label for="pn">Project Number</label></td>
                    <td><input type="text" id="pn" name="project_name"></td>
                </tr>
                <tr>
                    <td><label for="pc">Project Code</label></td>
                    <td><input type="text" id="pc" name="project_code"></td>
                </tr>
                <tr>
                    <td><label for="ind">Invoice Date</label></td>
                    <td><input type="date" id="ind" name="invoice_date"></td>
                </tr>
                <tr>
                    <td><label for="ad">Address</label></td>
                    <td><input type="text" id="ad" name="address"></td>
                </tr>
                <tr>
                    <td><label for="ph">Phone</label></td>
                    <td><input type="text" id="ph" name="phone"></td>
                </tr>
                <tr>
                    <td><label for="em">Email</label></td>
                    <td><input type="text" id="em" name="email"></td>
                </tr>
                <tr>
                    <td><label for="dos">Description Of Service</label></td>
                    <td><input type="text" id="dos" name="desof_service"></td>
                </tr>
                <tr>
                    <td><label for="am">Amount</label></td>
                    <td><input type="text" id="am" name="amount"></td>

                </tr>
                <tr>
                    <td></td>
                    <td><button>Submit</button></td>
                </tr>
            </table>

            </table>
        </form>

    </div>


    <script src="script.js"></script>

</body>

</html>