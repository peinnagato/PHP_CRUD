<?php
	class person{
		public $name, $age;

		function __construct($name, $age){
			$this->name = $name;
			$this->age = $age;
		}

		public function show(){
			echo $this->name." - ". $this->age."<br>";
		}
	}

	$p1= new person("raj",20);

	$p2= new person("Bimala",19);


	$p1->show();
	$p2->show();

?>