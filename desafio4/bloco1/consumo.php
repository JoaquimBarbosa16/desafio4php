<?php
$d=$l="";$res="";
if($_POST){
 $d=$_POST['d'];$l=$_POST['l'];
 if($l>0){$res=$d/$l;}
}
?>
<link rel="stylesheet" href="../style.css">
<h2>Consumo</h2>
<form method="post">
<input name="d" placeholder="Km">
<input name="l" placeholder="Litros">
<button>Calcular</button>
</form>
<p><?= $res?"Consumo: ".number_format($res,2):"" ?></p>