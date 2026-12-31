<?php
class DVD extends Work{
    private int $minutes;
    public function __construct($title, $author, $copies,$availablecopies,$minutes, $id = null)
    {
        parent::__construct($title, $author, $copies,$availablecopies, $id);
        $this->minutes = $minutes;
    }
    public function getTime(){
        return $this->minutes;
    }
    public function getLoanDays(){
        return 7;
    }
    public function getType(){
        return "DVD";
    }
    
}