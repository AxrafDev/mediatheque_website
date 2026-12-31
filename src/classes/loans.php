<?php
class Loan{

    private ?int $id;
    private DateTimeImmutable $loanDate;
    private DateTimeImmutable $dueDate;
    private ?DateTimeImmutable $returnDate = null;
    private Member $member;
    private Work $work;

    public function  __construct($member, $work, $loanDate, $dueDate, $returnDate = null, $id = null)  {
        $this->member = $member;
        $this->work = $work;
        $this->id= $id;
        $this->loanDate = $loanDate;
        $this->dueDate = $dueDate;
        $this->returnDate= $returnDate;
    }
    public function getLoanDate(){
        return $this->loanDate;
    }
    public function getDueDate(){
        return $this->dueDate;
    }
    public function getReturnDate() {
        return $this->returnDate;
    }
    public function isReturned(){
        return $this->returnDate !== null;
    }
    public function isLate(){
        $today = new DateTimeImmutable('today');
        return !$this->isReturned() && $this->dueDate < $today ;
    }
    public function giveBack(){
        if(!$this->isReturned()){
            $this->returnDate = new DateTimeImmutable('today');
        }
    }
    public function getId(){
        return $this->id;
    }
    public function getMember(){
        return $this->member;
    }
    public function getWork(){
        return $this->work;
    }

}