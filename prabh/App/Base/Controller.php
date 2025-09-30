<?php
namespace App\Base;

/**
 * Main Controller that every other controller should extend
 *
 * @author prabh
 */
class Controller {
    public function loadView($view,$data = [])
    {
        if(sizeof($data)>0)
        {
            extract($data);
        }
        include_once "../views/{$view}.php";
    }
    
    public function loadModel($path,$model)
    {
        include_once "../models/{$path}{$model}.php";
        $this->$model = new $model();
    }
}
