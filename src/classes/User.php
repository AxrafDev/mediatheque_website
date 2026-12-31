<?php
class User{
    private ?int $id;
    private string $name;
    private string $email;
    private string $passwordHash;
    private string $role;
    public function __construct($name,$email,$passwordHash,$role,$id = null){
        $this->name = $name;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
        $this->id = $id;
    }
    public function getId(){
        return $this->id;
    } 
    public function getName(){
        return $this->name;
    } 
    public function getEmail(){
        return $this->email;
    } 
    public function getPassword(){
        return $this->passwordHash;
    } 
    public function getRole(){
        return $this->role;
    } 

    public function checkPassword($password){
        return password_verify($password, $this->passwordHash);
    }
}