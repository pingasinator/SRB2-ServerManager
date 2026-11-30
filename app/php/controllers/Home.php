<?php

class HomeController{

    public HomeModel $model;
    public HomeView $view;

    function __construct(){
        $this->view = new HomeView();
        $this->model = new HomeModel();
        return $this;
    }
    function checkAction(): void{
        if(isset($_POST["action"])){
            switch($_POST["action"]){
                case "import_addon":
                    $this->model->importAddon();
                    break;

                case "update_addon":
                    $this->model->updateAddon($_POST["addonName"]);
                    break;
            }
        }
        $this->view->display();
    }
}