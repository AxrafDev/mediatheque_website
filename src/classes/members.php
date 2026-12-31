<?php
class Member {
    private ?int $id;
    private string $first_name;
    private string $last_name;
    private string $email;
    private ?string $telephone;
    private string $registration_date;
    private string $status;

    function __construct($first_name,$last_name,$email,$telephone,$registration_date,$status,$id = null){
         $this->id = $id;
         $this->first_name = $first_name;
         $this->last_name = $last_name;
         $this->email = $email;
         $this->telephone = $telephone;
         $this->registration_date = $registration_date ?? date('Y-m-d');
         $this->status = $status;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getFirstName(): string {
        return $this->first_name;
    }

    public function getLastName(): string {
        return $this->last_name;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getTelephone(): ?string {
        return $this->telephone;
    }

    public function getRegistrationDate(): string {
        return $this->registration_date;
    }

    public function getStatus(): string {
        return $this->status;
    }
    public function isActive(){
        return $this->status === "active";
    }
  
}
