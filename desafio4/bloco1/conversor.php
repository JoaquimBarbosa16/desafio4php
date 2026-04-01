<?php
$real=$cotacao="";$res=null;
if($_SERVER["REQUEST_METHOD"]=="POST"){
 $real=$_POST['real'];$cotacao=$_POST['cotacao'];
 if(is_numeric($real)&&is_numeric($cotacao)&&$cotacao>0){
  $res=$real/$cotacao;
 }
}
?>
<link rel="stylesheet" href="../style.css">
<h2>Conversor</h2>
<form method="post">
<input name="real" placeholder="Reais">
<input name="cotacao" placeholder="Cotação">
<button>Converter</button>
</form>
<p><?= $res?"US$ ".number_format($res,2,',','.'):"" ?></p>