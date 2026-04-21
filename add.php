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
        body {
            margin: 100px;
            padding: 100px;
            border: 1px solid black;
            box-shadow: 2px 2px 2px;
        }
    </style>
</head>

<body>
    <form id="form1" name="form1" method="POST" action="">
        <?php
        if (isset($_POST['btnsubmit'])) {
            $n1 = $_POST['txtnumber1'];
            $n2 = $_POST['txtnumber2'];
            $ans = $n1 + $n2;
            echo "<h1>The addition is $ans</h1>";
        }
        ?>
        <div class="mb-3">
            <label for="txtnumber1" class="form-label">Enter number1</label>
            <input type="text" class="form-control" id="txtnumber1" name="txtnumber1" value="<?php if (isset($_POST['txtnumber1']))
                echo $_POST['txtnumber1']; ?>" placeholder=" number1">
        </div>
        <div class="mb-3">
            <label for="txtnumber2" class="form-label">Enter number1</label>
            <input type="text" class="form-control" id="txtnumber2" name="txtnumber2" value="<?php if (isset($_POST['txtnumber2']))
                echo $_POST['txtnumber2']; ?>" placeholder="number2">
        </div>
        <div class="mb-3">
            <input type="submit" class="form-control btn btn-primary" id="btnsubmit" name="btnsubmit" value="Addition">
        </div>

</body>

</html>