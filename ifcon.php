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

</head>

<body>
    <form id="form1" name="form1" method="POST" action="">

        <h1>Find Big Number</h1>
        <?php
        if (isset($_POST['btnsubmit'])) {
            $a = $_POST['txtnumber1'];
            $b = $_POST['txtnumber2'];
            if ($a > $b) {
                echo "<h1 style=\"color:blue\">The $a is big</h1>";
            } else if ($b > $a) {
                echo "<h1 style=\"color:blue\">The $b is big</h1>";
            } else {
                echo "<h1 style=\"color:blue\">Both are same</h1>";
            }
        }
        ?>

       
        <div class="mb-3">
            <input type="submit" class="form-control btn btn-primary" id="btnsubmit" name="btnsubmit" value="SUBMIT">
        </div>

    </form>
</body>

</html>