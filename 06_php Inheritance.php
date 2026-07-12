PHP - Inheritance (การสืบทอดคลาส)

Inheritance (การสืบทอดคลาส) เป็นแนวคิดสำคัญของการเขียนโปรแกรมเชิงวัตถุ (OOP) ที่ช่วยให้ คลาสลูก (Child Class) สามารถสืบทอด Properties และ Methods ที่เป็น public และ protected จาก คลาสแม่ (Parent Class) ได้

นอกจากการสืบทอดสมาชิกจากคลาสแม่แล้ว คลาสลูกยังสามารถกำหนด Properties และ Methods ของตนเองเพิ่มเติมได้อีกด้วย

หมายเหตุ

Methods ที่กำหนดเป็น private ในคลาสแม่ จะไม่สามารถเข้าถึงได้จากคลาสลูก

การสืบทอดคลาสใน PHP ใช้คำสำคัญ extends

ตัวอย่างการสืบทอดคลาส

ในตัวอย่างต่อไปนี้ คลาส Strawberry สืบทอดมาจากคลาส Fruit ทำให้สามารถใช้งาน

Property $name
Property $color
Method __construct()
Method intro()

ที่อยู่ในคลาส Fruit ได้ และยังมีเมธอดของตนเองคือ message()

<?php
// Parent class
class Fruit {
  public $name;
  public $color;

  public function __construct($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }

  public function intro() {
    echo "The fruit is $this->name and the color is $this->color.<br>";
  }
}

// Strawberry is inherited from Fruit
class Strawberry extends Fruit {
  public function message() {
    echo "Am I a fruit or a berry? ";
  }
}

$strawberry = new Strawberry("Strawberry", "red");
$strawberry->intro();
$strawberry->message();
?>
คำอธิบายโค้ด
คลาส Fruit เป็น Parent Class
คลาส Strawberry เป็น Child Class โดยใช้คำสั่ง extends Fruit
คลาสลูกสามารถใช้งาน Constructor และ Method intro() ที่สืบทอดมาจากคลาสแม่ได้
คลาสลูกสามารถเพิ่ม Method ใหม่ คือ message()
ผลลัพธ์
The fruit is Strawberry and the color is red.
Am I a fruit or a berry?
PHP - Inheritance กับ Protected Access Modifier

ในบทก่อนหน้าได้เรียนรู้ว่า protected สามารถเข้าถึงได้เฉพาะ

ภายในคลาส
คลาสที่สืบทอดจากคลาสนั้น

แล้วหมายความว่าอย่างไร?

มาดูตัวอย่างต่อไปนี้

<?php
class Fruit {
  public $name;
  public $color;

  public function __construct($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }

  protected function intro() {
    echo "The fruit is $this->name and the color is $this->color.";
  }
}

class Strawberry extends Fruit {
  public function message() {
    echo "Am I a fruit or a berry? ";
  }
}

// Try to call all three methods from outside class
$strawberry = new Strawberry("Strawberry", "red");  // OK. __construct() is public
$strawberry->message(); // OK. message() is public
$strawberry->intro(); // ERROR. intro() is protected
?>
คำอธิบายโค้ด
Method intro() ถูกกำหนดเป็น protected
จึงไม่สามารถเรียกใช้งานจากภายนอกคลาสได้
Method message() เป็น public จึงเรียกใช้งานได้ตามปกติ
ผลลัพธ์
Fatal error:
Cannot access protected method Fruit::intro()
การเรียกใช้ Protected Method ภายในคลาสลูก

แม้ว่า Method ที่เป็น protected จะไม่สามารถเรียกจากภายนอกได้ แต่สามารถเรียกใช้งานจากภายในคลาสลูกได้

ตัวอย่าง

<?php
class Fruit {
  public $name;
  public $color;

  public function __construct($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }

  protected function intro() {
    echo "The fruit is $this->name and the color is $this->color.";
  }
}

class Strawberry extends Fruit {
  public function message() {
    echo "Am I a fruit or a berry? ";

    // Call protected method
    $this->intro();
  }
}

$strawberry = new Strawberry("Strawberry", "red");
$strawberry->message();
?>
คำอธิบายโค้ด
Method intro() เป็น protected
ภายในคลาส Strawberry สามารถเรียกใช้ $this->intro() ได้
ดังนั้นเมธอด message() จึงสามารถเรียกใช้ intro() ได้โดยไม่มีข้อผิดพลาด
ผลลัพธ์
Am I a fruit or a berry?
The fruit is Strawberry and the color is red.
PHP - Overriding Inherited Methods

คลาสลูกสามารถ Override Method หรือเขียนทับเมธอดที่สืบทอดมาจากคลาสแม่ได้ โดยใช้ชื่อเมธอดเดิม

ตัวอย่างต่อไปนี้ คลาส Strawberry เขียนทับทั้ง

__construct()
intro()

ของคลาส Fruit

<?php
class Fruit {
  public $name;
  public $color;

  public function __construct($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }

  public function intro() {
    echo "The fruit is $this->name and the color is $this->color.";
  }
}

class Strawberry extends Fruit {
  public $weight;

  public function __construct($name, $color, $weight) {
    $this->name = $name;
    $this->color = $color;
    $this->weight = $weight;
  }

  public function intro() {
    echo "A $this->name is $this->color, and the weight is $this->weight gram.";
  }
}

$strawberry = new Strawberry("Strawberry", "red", 50);
$strawberry->intro();
?>
คำอธิบายโค้ด
คลาสลูกสร้าง Constructor ใหม่
เพิ่ม Property weight
เขียนทับ Method intro()
เมื่อเรียก $strawberry->intro() จะใช้ Method ของคลาสลูกแทนคลาสแม่
ผลลัพธ์
A Strawberry is red, and the weight is 50 gram.
PHP - คำสำคัญ final

คำสำคัญ final ใช้เพื่อป้องกัน

การสืบทอดคลาส
การ Override Method
การป้องกันการสืบทอดคลาส

ตัวอย่าง

<?php
final class Fruit {
  // some code
}

// will result in error
class Strawberry extends Fruit {
  // some code
}
?>
คำอธิบาย
คลาส Fruit ถูกกำหนดเป็น final
ไม่สามารถสร้างคลาสลูกโดยใช้ extends ได้
หากพยายามสืบทอด จะเกิดข้อผิดพลาด
ผลลัพธ์
Fatal error:
Class Strawberry may not inherit from final class Fruit
การป้องกันการ Override Method

ตัวอย่าง

<?php
class Fruit {

  final public function intro() {
    // some code
  }

}

class Strawberry extends Fruit {

  // will result in error
  public function intro() {
    // some code
  }

}
?>
คำอธิบาย
Method intro() ถูกกำหนดเป็น final
คลาสลูกไม่สามารถเขียนทับ (Override) Method นี้ได้
หากพยายาม Override จะเกิดข้อผิดพลาด
ผลลัพธ์
Fatal error:
Cannot override final method Fruit::intro()
สรุป
Inheritance ช่วยให้คลาสลูกสามารถสืบทอด Properties และ Methods ที่เป็น public และ protected จากคลาสแม่ได้
ใช้คำสั่ง extends ในการสืบทอดคลาส
สมาชิกที่เป็น private ไม่สามารถเข้าถึงได้จากคลาสลูก
เมธอดที่เป็น protected ไม่สามารถเรียกจากภายนอกคลาสได้ แต่สามารถเรียกใช้งานภายในคลาสลูกได้
คลาสลูกสามารถ Override Method ของคลาสแม่ได้ หากเมธอดนั้นไม่ได้ถูกกำหนดเป็น final
คำสำคัญ final ใช้ป้องกันการสืบทอดคลาส หรือป้องกันการ Override เมธอด เพื่อรักษาพฤติกรรมของคลาสหรือเมธอดไม่ให้ถูกเปลี่ยนแปลง