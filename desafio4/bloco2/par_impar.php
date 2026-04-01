<?php
$n="";$r="";
if($_POST){$n=$_POST['n'];$r=$n%2==0?"PAR":"ÍMPAR";}
?>
<link rel="stylesheet" href="../style.css">
<form method="post">
<input name="n"><button>Ver</button>
</form>
<p><?= $r ?></p>