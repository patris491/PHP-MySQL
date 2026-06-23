<?php
function maximum($x,$y) {
    if ($x<$y) {
        return $y;
    } else {
        return$x;
    }
}
$greatest = maximum(-50,30);
echo "<br><h1>themaximum number is:$greatest </h1><br>;";

?>