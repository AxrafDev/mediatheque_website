<?php
abstract class Work {
    protected ?int $id = null ;
    protected string $title ;
    protected string $author ;
    protected int $copies;
    protected int $availablecopies;


    public function __construct($title,$author,$copies,$availablecopies,$id = null)
    {
        $this->availablecopies = $availablecopies;
        $this->title = $title;
        $this->author = $author;
        $this->copies = $copies;
        $this->id = $id;
    }

    public function getTitle(){
        return $this->title;
    }
      public function getAuthor(){
        return $this->author;
    }
      public function getCopies(){
        return $this->copies;
    }
      public function getId(){
        return $this->id;
    }
    public function isAvailable(){
        return $this->availablecopies > 0;
    }
    public function getAvailablecopies(){
        return $this->availablecopies;
    }
    abstract public function getLoanDays();
    abstract public function getType();

}