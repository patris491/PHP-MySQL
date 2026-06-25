<?php
$fruts=array("apple","strabarry","pare","banana");


for($i=0;$i<count($fruts);$i++){
    echo "<br>";
    echo $fruts[$i];
}


foreach($fruts as $frut){
    echo $frut;
    echo "<hr>";
}
 
$my_file=fopen("ds.txt","w");
// $my_text="\ndigital School \n";
for($i=1;$i<101;$i++)
    {fwrite($my_file,"test test test $i\n");
}

fclose($my_file);
?>

