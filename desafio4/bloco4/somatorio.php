<?php
$r=0;
if($_POST){
 $n=$_POST['n'];
 for($i=1;$i<=$n;$i++)$r+=$i;
}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input name="n"><button>Somar</button>
</form>
<p><?= $r ?></p>