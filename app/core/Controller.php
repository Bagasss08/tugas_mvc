<?php


class Controller {
 public function  view($view, $data= [])
 {
     require_once '../app/views/' .$view . '.php';
 }
//  function __construct()
//  {
//     echo '<br>';
//     echo "File ini berada di folder core";
//  }
}