<?php
$r="";
if($_POST){
 $nums=$_POST['n'];
 $m=$nums[0];
 foreach($nums as $v){if($v>$m)$m=$v;}
 $r=$m;
}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input name="n[]"><input name="n[]"><input name="n[]"><input name="n[]"><input name="n[]">
<button>Ver</button>
</form>
<p><?= $r ?></p>