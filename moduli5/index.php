<?php
$students=array(
    array("drini","prishtine",13),
        array("edlira","prishtine",17),
            array("lindriti","prishtine",16),
                array("patris","prishtine",16),
                    array("syAr","prishtine",16),
);

for ($row=0;$row<$count($students);$row++){
    echo "<ul>"
    for($column=0;$column<count($studens[$row]);$column++){
        echo "<li>".$students[$row][$column]."</li>";
    }
    echo "</ul>"
}

$grades=array(
    "math"=>3,
    "history" =>5,
    "english L" =>4,
);

echo $grades["history"];
?>