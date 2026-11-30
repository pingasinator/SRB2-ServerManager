<?php

class HomeView{

    /**
     * Loads and outputs the `app/html/home.html` template to the browser.
     * Dynamic data (server list and addons) is subsequently fetched asynchronously by `home.js` via `APIController`.
     *
     * @return void
     */
    public function display(): void{
        include("app/html/home.html");
    }
}