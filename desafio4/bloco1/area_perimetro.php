<?php
$b=$h="";$area=$peri="";
if($_POST){
 $b=$_POST['b'];$h=$_POST['h'];
 if(is_numeric($b)&&is_numeric($h)){
  $area=$b*$h;
  $peri=2*($b+$h);
 }
}
?>
<link rel="stylesheet" href="../style.css">
<h2>Área e Perímetro</h2>
<form method="post">
<input name="b" placeholder="Base">
<input name="h" placeholder="Altura">
<button>Calcular</button>
</form>
<p>Área: <?= $area ?> | Perímetro: <?= $peri ?></p>