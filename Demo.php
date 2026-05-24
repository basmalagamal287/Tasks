<?php
//1st
function salary($hours , $wage){
      return($hours * $wage);
}

$hours= 9;
$wage=1000;
$Total_salary=salary($hours , $wage);
echo($Total_salary);

echo("<br><br>");

//2nd
for ($x=0 ; $x<=20 ; $x+=2)
    echo ($x); 

echo("<br><br>");

//3rd

$balance=1000;
$withdraw=200;
$balance-=$withdraw;
while($balance>=200) {
    echo("succseful transaction <br> your current balance is: $balance");
    $balance-=200;
}
echo"<br>";
echo("No sufficient amount");

echo"<br><br>";

//4th
$students=["Omnia","Reham","Basmala"];
var_dump($students);

echo("<br><br>");

//5th
$grades= array(
    array("name"=>"Omnia","grade in math"=>85,"grade in English"=>85,"grade in Arabic"=>100,"grade in chemistry"=>75),
    array("name"=>"Reham","grade in math"=>100,"grade in English"=>60,"grade in Arabic"=>50,"grade in chemistry"=>70),
    array("name"=>"Basmala","grade in math"=>70,"grade in English"=>65,"grade in Arabic"=>100,"grade in chemistry"=>100),
    array("name"=>"Selim","grade in math"=>100,"grade in English"=>100,"grade in Arabic"=>100,"grade in chemistry"=>100),
    array("name"=>"Layla","grade in math"=>50,"grade in English"=>85,"grade in Arabic"=>100,"grade in chemistry"=>75)
);
var_dump($grades);
echo("<br><br>");
print_r($grades);
echo("<br><br>");

$students=array("name"=>"Ahmed","id"=>51325262,"level"=>3);
foreach($students as $key=> $value){
    echo("$key: $value" . "<br>");
}
echo("<br><br>");
$names=["Basmala","Reham","Omnia"];
$names[]="Selim";
array_push($names, "Layla","Ann","Mohammed");
print_r($names);
echo("<br><br>");
$names[5]="Yehia";
print_r($names);
echo("<br><br>");
unset($names[5]);
array_splice($names,4,6);
print_r($names);
echo("<br><br>");

//final
$student = [
    ["name"=>"Basmala","age"=> 20,"level"=>2],
    ["name"=>"Reham","age"=> 22,"level"=>3],
    ["name"=>"Omnia","age"=> 21,"level"=>3]
];
function filter($students){
    $filtered=[];
}
foreach($students as $student){
    if ($student["level"] ==3 ){
        $filtered[]=$student;
    }
}
return $filtered;
$lvl3students=filter($students);
print_r($lvl3students);