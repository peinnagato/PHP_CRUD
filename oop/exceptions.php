<?php

$n=5;
// $div = 2/$n;

// echo $div;

// if($n>0){
// 	$div= 2/$n;
// 	echo $div;
// }else
// {
// 	echo "Enter the valid Number";
// }

try{
	if($n <=0){
		throw new Exception("Enter the valid number");
	}
	$div= 2/$n;
	echo $div;

}catch(Exception $e){
	echo $e->getMessage();

}

?>