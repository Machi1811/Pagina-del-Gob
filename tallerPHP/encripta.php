<?php
function encripta($cad)
{
    $l=strlen($cad);
    for($x=0;$x<=$l-1;$x++)
	{		
		$car=(substr(trim($cad),$x,1));
		$cade=trim($cade).trim(chr(ord($car)+3)).rand(0,9).chr(rand(ord("A"),ord("Z")));
	}
	return($cade);
}

function desencripta($cad)
{
    $l=strlen($cad);
    for($x=0;$x<=$l-1;$x++)
	{		
		$car=(substr(trim($cad),$x,1));
		$cade=trim($cade).trim(chr(ord($car)-3));
		$x+=2;
	}
	return($cade);
}
	
?>