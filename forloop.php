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

        <?php
        if (isset($_POST['btnsubmit'])) {
            $a = array(10, 20, 30, 405);
            for ($i = 0; $i < count($a); $i++) {
                echo "<h2>$a[$i]</h2>";
            }

            foreach ($a as $i) {
                echo "<h2>$i</h2>";
            }

        }
        ?>


        <div class="mb-3">
            <input type="submit" class="form-control btn btn-primary" id="btnsubmit" name="btnsubmit" value="SUBMIT">
        </div>

    </form>
</body>

</html>