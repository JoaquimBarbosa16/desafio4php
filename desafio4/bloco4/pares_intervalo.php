<?php
$res="";
if($_POST){
 for($i=$_POST['i'];$i<=$_POST['f'];$i++){
  if($i%2==0)$res.="$i ";
 }
}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input name="i"><input name="f"><button>Ver</button>
</form>
<p><?= $res ?></p>