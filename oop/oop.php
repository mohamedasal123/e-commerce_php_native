<?php 

class main{ 
      public $username ; 
      public $age ; 

      public function sayhi($user  , $add) { 
           $this->username = $user  ;
           $this->age  = $add ; 

           return $user . $add  ;
      }
      public function __construct ($user , $add) { 
          $this->username = $user  ;
          $this->age  = $add ; 
      }
}
$main = new main("ahmed" , "24") ; 
echo $main->username  ; 
echo "</br>" ; 
echo $main->sayhi("mohamed" ,  24) ; 

class user { 
   public $name = "mohamed" ; 
   public $age = "24" ; 

   public function sayhello() {
      return "hello ".$this->name; 
   }

}
$obj = new user() ; 

echo $obj->name  ;
echo $obj->age ; 
var_dump($obj) ; 
echo "<br>" ; 
echo $obj->sayhello() ; 


// 
$obj2 = new user() ; 
$obj2->name  = "ahmed"  ;
echo "<br>" ; 
echo $obj2->name  ;
echo "<br>" ; 
echo $obj->name  ;

class test { 
     public $username ; 
     public $address  ; 

     public function test($user , $add) { 
        $this->username = $user ;
        $this->address  =$add ; 
    
    } 
    public function __construct($user  ,$add) {
         $this->username = $user ;
        $this->address  =$add ; 
    }

}

$test = new test("ahemd"  ,"tanta") ; 
// $test->test("mohamed" , "aga") ; 
echo "<br>" ; 
echo $test->username ; 
echo "<br>" ; 
echo $test->address ; 

// static  

class state { 
   public static $name = "mohamed" ; 
   public static $age = "24" ; 

   public static function sayhell() {
      return "hello "; 
   }
   public const m = "hello" ;


}
echo "<br>" ;
echo state::$name ; 
echo "<br>" ;
echo state::$age ;
echo "<br>" ;
echo state::sayhell() ;
echo "<br>" ;
echo state::m ; 

// inhertance  

class cars {
  public $name = "mohamed ibrahim" ;
  public $color ; 
  public $model ; 
  public $years ; 
  public function  setData($color , $model , $years) { 
     $this->color = $color ;
     $this->model = $model ; 
     $this->years = $years ;

}
}
// interhane 
class inter extends cars {
   public $price ; 
   public function setPrice($price) { 
          $this->price = $price ; 
   }
}
// new object 
echo "<br>/________________________/<br>" ;
$new_obj = new cars() ; 
$new_obj->setData("RED" , "A4"  , 2020) ; 
echo "<br>" ;
echo $new_obj->color ;
echo "<br>" ;
echo $new_obj->model ;
echo "<br>" ;
echo $new_obj->years ;

//  
$new_inter = new inter(); 
$new_inter->setData("RED" , "A4"  , 2020) ;
$new_inter->setPrice(10000000000000) ;
echo "<br>" ;
echo $new_inter->color ;
echo "<br>" ;
echo $new_inter->model ;
echo "<br>" ;
echo $new_inter->years ;
echo "<br>" ;
echo $new_inter->price ;
echo "<br>" ;
echo $new_inter->name ; 

// public . privite  , protected 

class person { 
     public $name = "mohamed" ; 
}
$objj = new person() ; 
echo "<br>" ;
echo $objj->name ;
echo "<br>" ;
class std { 
     private $name = "mohamed"  ;
     public function getName() { 
      return $this->name ; 
   }

}
$objj_pri = new std() ; 
echo $objj_pri->getName() ;
echo "<br>" ;


// protected 
class stdd { 
     protected $name = "mohamed"  ;
     public function getName() { 
      return $this->name ; 
   }

}
$objj_pro = new stdd() ; 
echo $objj_pro->getName() ;











?>