<?php

class User {
    public $name;
    public $ws;

    function __construct($name, $ws) {
        $this->name = $name;
        $this->ws = $ws;
    }
}