<?php
$r="";
if($_POST){
 $nums=$_POST['n'];
 $s=0;foreach($nums as $v)$s+=$v;
 $r=$s/count($nums);
}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input name="n[]"><input name="n[]"><input name="n[]"><input name="n[]"><input name="n[]">
<button>Calc</button>
</form>
<p><?= $r ?></p>