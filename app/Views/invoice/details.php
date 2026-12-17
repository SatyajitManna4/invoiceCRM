<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>

<body>

    <form action="<?= base_url('details-store') ?>" method="post">

        <label for="in">Invoice Number</label>
        <input type="text" id="in" name="invoice_no"><br><br>

        <label for="pn">Project Number</label>
        <input type="text" id="pn" name="project_name"><br><br>

        <label for="pc">Project Code</label>
        <input type="text" id="pc" name="project_code"><br><br>

        <label for="ind">Invoice Date</label>
        <input type="date" id="ind" name="invoice_date"><br><br>

        <label for="ad">Address</label>
        <input type="text" id="ad" name="address"><br><br>

        <label for="ph">Phone</label>
        <input type="text" id="ph" name="phone"><br><br>

        <label for="em">Email</label>
        <input type="text" id="em" name="email"><br><br>

        <label for="dos">Description Of Service</label>
        <input type="text" id="dos" name="desof_service"><br><br>

        <label for="am">Amount</label>
        <input type="text" id="am" name="amount">

        <button>Submit</button>
    </form>

    <a href="<?= base_url('preview') ?>">preview</a>


</body>

</html>