<?php
namespace Models;

class User {

    protected $username;
    protected $password;

    public function __construct($username, $password){
        $this->username = $username;
        $this->password = $password;
    }

    public function login(){
        return "User login";
    }
}