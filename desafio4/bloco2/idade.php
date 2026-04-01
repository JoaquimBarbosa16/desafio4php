<?php
$ano="";$res="";
if($_POST){
 $ano=$_POST['ano'];
 $idade=date('Y')-$ano;
 if($idade>=18&&$idade<70)$res="Obrigatório";
 elseif($idade>=16)$res="Facultativo";
 else $res="Não vota";
}
?>
<link rel="stylesheet" href="../style.css">
<h2>Idade</h2>
<form method="post">
<input name="ano" placeholder="Ano">
<button>Ver</button>
</form>
<p><?= $res ?></p>