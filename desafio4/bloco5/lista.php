<?php
$res="";
if(isset($_POST['itens'])){
 foreach($_POST['itens'] as $i)$res.="$i ";
}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input type="checkbox" name="itens[]" value="Arroz">Arroz
<input type="checkbox" name="itens[]" value="Feijão">Feijão
<button>Enviar</button>
</form>
<p><?= $res ?></p>