<?php
include './routes.php';
function delegate()
{
    if(Method_Post):
        delegate_post();
    else:
        delegate_get();
    endif;
}

function delegate_get(){
    if(isset(GET[Current_Path])):
        $route = GET[Current_Path];
        $classPath = $route[0];
        $methodName = $route[1];
        useMethod ($classPath, $methodName);
    else:
        echo "Cannot Get ".Current_Path;
    endif;
}

function delegate_post(){     
    if(isset(POST[Current_Path])):
        $route = POST[Current_Path];
        $classPath = $route[0];
        $methodName = $route[1];
        useMethod ($classPath, $methodName);
    else:
        echo "Cannot POST ".Current_Path;
    endif;
}