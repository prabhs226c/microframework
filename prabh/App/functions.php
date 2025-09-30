<?php
function useMethod($classPath,$methodName)
{
    include_once("controllers/{$classPath}.php");
    $possibleMix = explode("/", $classPath);
    $className = $possibleMix[sizeOf($possibleMix)-1];
    $obj = new $className();
    if(method_exists($obj,$methodName)):
        $obj->$methodName();
    else:
        echo "Method doesnot exists";
    endif;
}
