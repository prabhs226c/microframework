<?php
$POST = [];
$GET = []; 

$POST['/'] = ['TestController','test']; //[uri] = [classpath,function]
$GET['/'] = ['TestController','testGet'];
$GET['/main'] = ['TestController','anotherfunction'];

define("GET",$GET);
define("POST",$POST);