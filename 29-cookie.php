<?php
// COOKIE

setcookie('user','Carlos Neto', time()+3600);
setcookie('email','Car@gmail.com', time()+3600);
setcookie('ultima pesquisa','tenis adidas', time()+3600);

var_dump($_COOKIE);