<?php
$r="";
if($_POST){
 $m=$_POST['m'];
 $meses=[1=>"Jan",2=>"Fev",3=>"Mar"];
 $r=$meses[$m]??"Inválido";
}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input name="m"><button>Ver</button>
</form>
<p><?= $r ?></p>