<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  </head>
  <body>
	<h1 class="text-center text-dark bg-warning">Find Maximum among two</h1>
<?php
if(isset($_POST['btnsubmit']))
{
	$a=$_POST['txtnumber1'];
	$b=$_POST['txtnumber2'];
	echo "<h1 style=\"color:blue\">The a is $a</h1>";
	echo "<h1 style=\"color:blue\">The b is $b</h1>";

	if($a>$b)
	{
		echo "<h1 style=\"color:blue\">The $a is Maximum</h1>";
	}
	else if($b>$a)
	{
		echo "<h1 style=\"color:blue\">The $b is Maximum</h1>";
	}
	else
	{
		echo "<h1 style=\"color:blue\">Both are Maximum</h1>";
	}
}

?>
<form id="form1" name="form1" action="" method="POST">
<div class="mb-3">
  <label for="txtnumber1" class="form-label">Enter Number1</label>
  <input type="text" class="form-control" id="txtnumber1" name="txtnumber1" placeholder="Enter number1" value="<?php if(isset($_POST['txtnumber1'])) echo $_POST['txtnumber1']?>">
</div>
<div class="mb-3">
  <label for="txtnumber2" class="form-label">Enter Number2</label>
  <input type="text" class="form-control" id="txtnumber2" name="txtnumber2" placeholder="Enter number2" value="<?php if(isset($_POST['txtnumber2'])) echo $_POST['txtnumber2']?>">
  
</div>
<div class="mb-3">
  <input type="submit" class="btn btn-primary form-control" id="btnsubmit" name="btnsubmit" value="GET MAX">
  
</div>

</form>

  </body>
</html>
