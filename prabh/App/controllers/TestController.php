<?php

use App\Base\Controller;
/**
 * Description of TestController
 *
 * @author prabh
 */
class TestController extends Controller{
    public function test()
    {
        echo "running from test";
    }
    public function testGet(){
        echo "prabh";
    }
    
    public function anotherfunction()
    {
        echo "another pipa ";
    }
}
