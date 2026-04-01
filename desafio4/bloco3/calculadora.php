<?php
$n1=$n2="";$r="";
if($_POST){
 $n1=$_POST['n1'];$n2=$_POST['n2'];$op=$_POST['op'];
 switch($op){
  case "+":$r=$n1+$n2;break;
  case "-":$r=$n1-$n2;break;
  case "*":$r=$n1*$n2;break;
  case "/":$r=$n2!=0?$n1/$n2:"erro";break;
 }
}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input name="n1"><input name="n2">
<select name="op"><option>+</option><option>-</option><option>*</option><option>/</option></select>
<button>Calcular</button>
</form>
<p><?= $r ?></p>