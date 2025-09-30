<?php

$request_method_get = $_SERVER['REQUEST_METHOD'] == "GET"; 
$request_method_post = $_SERVER['REQUEST_METHOD'] == "POST"; 

$currentPath = isset($_SERVER['PATH_INFO']) && $_SERVER['PATH_INFO']!= "/" ?rtrim($_SERVER['PATH_INFO'],"/"):"/";
define("Current_Path", $currentPath);
define("Method_Post",$request_method_post);
define("Method_Get",$request_method_get);