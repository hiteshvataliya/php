<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <style>
        .header {
            color: blue;
        }
    </style>
</head>

<body style="text-align: center;">
    <?php
    $n1 = "VATALIYA SOFT-TECH";
    print ("Welcome To");
    echo "<h1 class=\"header\">$n1</h1>";

    ?>
    <form id="form1" name="form1" method="POST" action="">
        <h1>Addition of Two numbers</h1>
        <?php
        if (isset($_POST['btnsubmit'])) {
            $a = $_POST['txtnumber1'];
            $b = $_POST['txtnumber2'];
            if ($a >= $b) {
                $max = $a;
            } else {
                $max = $b;
            }
            echo "<h1>The Maximum is $max</h1>";

        }
        ?>
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Enter number1</label>
            <input type="text" class="form-control" id="txtnumber1" name="txtnumber1" placeholder="number" value="">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Enter number2</label>
            <input type="text" class="form-control" id="txtnumber2" name="txtnumber2" placeholder="number" value="">
        </div>
        <div class="mb-3">
            <input type="submit" class="form-control btn btn-primary" id="btnsubmit" name="btnsubmit" value="SUBMIT">
        </div>

    </form>

</body>

</html>