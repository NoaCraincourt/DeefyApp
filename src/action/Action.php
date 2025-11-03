<?php

namespace IUT\deefy\action;

abstract class Action {

    protected ?string $http_method = null;
    protected ?string $hostname = null;
    protected ?string $script_name = null;
   
    public function __construct(){
        $this->http_method = $_SERVER['REQUEST_METHOD'];
        $this->hostname = $_SERVER['HTTP_HOST'];
        $this->script_name = $_SERVER['SCRIPT_NAME'];
    }
    
    /**
     * Méthode invoquée automatiquement à l'instanciation
     * Permet d'appeler execute() sans appel explicite
     */
    public function __invoke(): string {
        return $this->execute();
    }
    
    /**
     * Méthode principale qui dispatch vers get() ou post()
     * selon la méthode HTTP
     */
    public function execute(): string {
        return match($this->http_method) {
            'GET' => $this->get(),
            'POST' => $this->post(),
            default => $this->get()
        };
    }
    
    /**
     * Traite les requêtes GET
     */
    protected function get(): string {
        return "<p>Méthode GET non implémentée</p>";
    }
    
    /**
     * Traite les requêtes POST
     */
    protected function post(): string {
        return "<p>Méthode POST non implémentée</p>";
    }


    
}