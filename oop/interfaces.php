<?php

interface parent1{
	function calc($a, $b);
}

interface parent2{
	function sub($c, $d);
}

class childclass implements parent1, parent2{

	public function calc($a, $b){
		echo $a+$b;
	}

	public function sub($c, $d){
		echo $c-$d;
	}
}

// $test = new parent1();
$test = new childclass();
$test->calc(20,35);
$test->sub(40,30);

?>