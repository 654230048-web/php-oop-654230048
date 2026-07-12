PHP - Interfaces

Interface (อินเทอร์เฟซ) เป็นโครงสร้างที่ใช้กำหนดว่า คลาสจะต้องมีเมธอด (Methods) ใดบ้าง โดยกำหนดเพียงชื่อและรูปแบบของเมธอด แต่ ไม่กำหนดรายละเอียดการทำงาน (Implementation)

กล่าวคือ Interface ทำหน้าที่เป็น ข้อกำหนด (Contract) ที่คลาสซึ่งนำ Interface ไปใช้งานจะต้องปฏิบัติตาม

การประกาศ Interface ในภาษา PHP ใช้คำสำคัญ interface และเมธอดทั้งหมดที่ประกาศภายใน Interface จะต้องเป็น public

interface InterfaceName {
  public function method1();
  public function method2();
}

หากต้องการให้คลาสใช้งาน Interface จะต้องใช้คำสำคัญ implements

คลาสที่ใช้งาน Interface จะต้องสร้างเมธอดทุกตัวที่ประกาศไว้ใน Interface

class ClassName implements InterfaceName {

  public function method1() {
    // some code
  }

  public function method2() {
    // some code
  }

}
ตัวอย่างการใช้งาน Interface

ตัวอย่างต่อไปนี้สร้าง Interface ชื่อ Animal ซึ่งมีเมธอด makeSound()

คลาส Cat และ Dog นำ Interface นี้ไปใช้งาน และทั้งสองคลาสจะต้องสร้างเมธอด makeSound()

<?php
// Define the interface
interface Animal {
  public function makeSound();
}

// Implement the interface in a class
class Cat implements Animal {
  public function makeSound() {
    echo "Meow";
  }
}

// Implement the interface in another class
class Dog implements Animal {
  public function makeSound() {
    echo "Woff";
  }
}

$cat = new Cat();
$cat->makeSound();

$dog = new Dog();
$dog->makeSound();
?>
คำอธิบายโค้ด (Example Explained)
สร้าง Interface ชื่อ Animal
ภายใน Interface มีเมธอด makeSound()
คลาส Cat ใช้คำสั่ง implements Animal
คลาส Dog ใช้คำสั่ง implements Animal
ทั้งสองคลาสจำเป็นต้องสร้างเมธอด makeSound()
เมื่อสร้างออบเจ็กต์แล้วสามารถเรียกใช้งานเมธอด makeSound() ได้
ผลลัพธ์
Meow
Woff
PHP - Interfaces vs. Abstract Classes

Interface มีลักษณะคล้ายกับ Abstract Class แต่มีความแตกต่างกันดังนี้

Interface	Abstract Class
ไม่สามารถมี Properties ได้	สามารถมี Properties ได้
เมธอดทั้งหมดต้องเป็น public	เมธอดสามารถเป็น public หรือ protected ได้
เมธอดทุกตัวเป็น Abstract โดยอัตโนมัติ จึงไม่ต้องใช้คำว่า abstract	สามารถมีทั้ง Abstract Method และ Method ปกติ
คลาสสามารถ implements Interface พร้อมกับ extends คลาสอื่นได้	คลาสสามารถสืบทอดได้เพียงคลาสเดียว

Interface ช่วยให้หลายคลาสสามารถทำงานภายใต้มาตรฐานเดียวกัน แม้ว่ารายละเอียดการทำงานของแต่ละคลาสจะแตกต่างกัน

แนวคิดนี้เรียกว่า Polymorphism (พหุรูป) ซึ่งหมายถึง การที่หลายคลาสสามารถตอบสนองต่อเมธอดเดียวกันในรูปแบบที่แตกต่างกัน

PHP - การใช้งาน Interfaces

ตัวอย่างต่อไปนี้สร้าง Interface Animal ซึ่งมีเมธอดทั้งหมด 2 ตัว ได้แก่

fromFamily()
makeSound()

คลาส Cat และ Dog จะต้องสร้างเมธอดทั้งสองเมธอดนี้

<?php
interface Animal {
  public function fromFamily();
  public function makeSound();
}

class Cat implements Animal {
  public function fromFamily() {
    echo "From family: Felidae (Relatives: lions, tigers, jaguars, lynx, cougars, and cheetahs).<br>";
  }

  public function makeSound() {
    echo "Sound: Meow.";
  }
}

class Dog implements Animal {
  public function fromFamily() {
    echo "From family: Canidae (Relatives: wolves, foxes, coyotes, jackals, and domestic dogs).<br>";
  }

  public function makeSound() {
    echo "Sound: Woff.";
  }
}

echo "<h3>Cats</h3>";

$cat = new Cat();
$cat->fromFamily();
$cat->makeSound();

echo "<h3>Dogs</h3>";

$dog = new Dog();
$dog->fromFamily();
$dog->makeSound();
?>
คำอธิบายโค้ด (Example Explained)
สร้าง Interface Animal
Interface กำหนดให้ทุกคลาสต้องมีเมธอด
fromFamily()
makeSound()
คลาส Cat และ Dog ใช้คำสั่ง implements Animal
ทั้งสองคลาสจึงต้องสร้างเมธอดทั้งสองเมธอดให้ครบ
เมธอด fromFamily() ใช้แสดงข้อมูลเกี่ยวกับวงศ์ของสัตว์
เมธอด makeSound() ใช้แสดงเสียงร้องของสัตว์แต่ละชนิด
เมื่อสร้างออบเจ็กต์ของแต่ละคลาสและเรียกใช้งานเมธอด จะได้ผลลัพธ์แตกต่างกัน แม้ว่าจะใช้ชื่อเมธอดเดียวกัน
ผลลัพธ์
Cats

From family: Felidae (Relatives: lions, tigers, jaguars, lynx, cougars, and cheetahs).

Sound: Meow.

Dogs

From family: Canidae (Relatives: wolves, foxes, coyotes, jackals, and domestic dogs).

Sound: Woff.
ข้อดีของการใช้ Interface
กำหนดมาตรฐานการทำงานให้กับหลายคลาส
ทำให้หลายคลาสสามารถใช้งานเมธอดชุดเดียวกันได้
รองรับแนวคิด Polymorphism ทำให้สามารถเรียกใช้เมธอดเดียวกันกับออบเจ็กต์หลายประเภทได้
ลดการพึ่งพาโครงสร้างของคลาส (Loose Coupling)
ทำให้ระบบสามารถขยายและปรับปรุงได้ง่ายในอนาคต
สรุป
Interface เป็นโครงสร้างที่ใช้กำหนดรูปแบบของเมธอด โดยไม่กำหนดรายละเอียดการทำงาน
ประกาศด้วยคำสั่ง interface
คลาสที่ใช้งาน Interface ต้องใช้คำสั่ง implements
คลาสที่ implements Interface จะต้องสร้างเมธอดทุกตัวที่ประกาศไว้ใน Interface
เมธอดทั้งหมดภายใน Interface ต้องเป็น public
Interface ไม่สามารถมี Properties ได้
Interface ช่วยให้หลายคลาสทำงานภายใต้มาตรฐานเดียวกัน และรองรับแนวคิด Polymorphism ซึ่งช่วยให้โปรแกรมมีความยืดหยุ่นและขยายระบบได้ง่าย