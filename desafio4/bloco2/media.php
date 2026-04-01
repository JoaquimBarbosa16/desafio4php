<?php
$n1=$n2="";$m="";$sit="";
if($_POST){
 $n1=$_POST['n1'];$n2=$_POST['n2'];
 if(is_numeric($n1)&&is_numeric($n2)){
  $m=($n1+$n2)/2;
  $sit=$m>=7?"Aprovado":($m>=4?"Recuperação":"Reprovado");
 }
}
?>
<link rel="stylesheet" href="../style.css">
<h2>Média</h2>
<form method="post">
<input name="n1"><input name="n2"><button>Calc</button>
</form>
<p><?= $m?"$m - $sit":"" ?></p>