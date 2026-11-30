<?php

class ServerView{

    /**
     * Loads and outputs the `app/html/server.html` template to the browser.
     * Server-specific configuration, logs, and player lists are subsequently populated asynchronously by `server.js` via `APIController`.
     *
     * @return void
     */
    public function display(): void{
        include("app/html/server.html");
    }
}