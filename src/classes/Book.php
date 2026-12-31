<?php
class Book extends Work{
    private string $isbn;
    public function __construct($title, $author, $copies,$availablecopies, $isbn, $id = null)
    {
        parent::__construct($title, $author, $copies,$availablecopies, $id);
        $this->isbn = $isbn;
    }
    public function getIsbn(){
        return $this->isbn;
    }
    public function getLoanDays(){
        return 21;
    }
    public function getType(){
        return "Book";
    }
    public function checkIsbn($isbn){
        return   "complete the method";
    }
    
}