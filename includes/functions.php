<?php


function clean($data){

return htmlspecialchars(
$data,
ENT_QUOTES,
'UTF-8'
);

}


?>