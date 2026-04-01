<?php
$n="";$r="";
if($_POST){
 switch($_POST['n']){
  case 1:$r="Domingo";break;
  case 2:$r="Segunda";break;
  default:$r="Inválido";
 }
}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input name="n"><button>Ver</button>
</form>
<p><?= $r ?></p>