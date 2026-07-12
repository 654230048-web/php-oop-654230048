PHP - Traits คืออะไร?

Trait เป็นกลไกที่ช่วยให้สามารถนำ Methods (เมธอด) กลับมาใช้ซ้ำในหลายคลาสได้ โดยไม่ต้องเขียนโค้ดเดิมซ้ำหลายครั้ง

Trait สามารถประกอบด้วย

Methods
Abstract Methods

และเมธอดภายใน Trait สามารถกำหนดระดับการเข้าถึง (Access Modifier) ได้ทุกประเภท ได้แก่

public
protected
private

Trait ช่วยให้สามารถนำเมธอดชุดเดียวกันไปใช้ในหลายคลาสได้อย่างอิสระ จึงเป็นอีกหนึ่งกลไกสำหรับ Code Reuse (การนำโค้ดกลับมาใช้ซ้ำ)

การสร้าง Trait (Define a Trait)

Trait ถูกประกาศด้วยคำสำคัญ trait ตามด้วยชื่อของ Trait

ตัวอย่าง

trait TraitName {
  // some code...
}
การใช้งาน Trait (Use the Trait)

หากต้องการนำ Trait ไปใช้งานภายในคลาส ให้ใช้คำสำคัญ use ตามด้วยชื่อของ Trait

ตัวอย่าง

class MyClass {
  use TraitName;
}
ตัวอย่างการใช้งาน Trait

ตัวอย่างต่อไปนี้สร้าง Trait ชื่อ message1 จากนั้นสร้างคลาส Welcome ซึ่งนำ Trait นี้มาใช้งาน ทำให้คลาสสามารถเรียกใช้เมธอดทั้งหมดที่อยู่ภายใน Trait ได้

<?php
// Define a trait
trait message1 {
  public function msg1() {
    echo "PHP OOP is fun! ";
  }
}

// Use the trait in a class
class Welcome {
  use message1;
}

$obj = new Welcome();
$obj->msg1();
?>
คำอธิบายโค้ด (Example Explained)
สร้าง Trait ชื่อ message1
ภายใน Trait มีเมธอด msg1()
คลาส Welcome ใช้คำสั่ง use message1
ทำให้คลาส Welcome สามารถเรียกใช้เมธอด msg1() ได้ทันที
สร้างออบเจ็กต์ $obj และเรียกใช้งานเมธอด msg1()
ผลลัพธ์
PHP OOP is fun!

คำแนะนำ (Tip)

หากมีคลาสอื่นที่ต้องการใช้เมธอด msg1() ก็สามารถใช้ Trait message1 ได้เช่นกัน โดยไม่ต้องคัดลอกโค้ดเดิมไปเขียนซ้ำ ช่วยลดการเขียนโค้ดซ้ำ (Code Duplication)

PHP - สองคลาสใช้งาน Trait เดียวกัน

ตัวอย่างต่อไปนี้สร้าง Trait ชื่อ message1 ซึ่งมีเมธอดทั้งหมด 3 เมธอด จากนั้นสร้างคลาส Welcome และ Welcome2 โดยทั้งสองคลาสใช้ Trait เดียวกัน

อย่างไรก็ตาม

คลาส Welcome เรียกใช้เพียงเมธอดเดียว
คลาส Welcome2 เรียกใช้ทั้งสามเมธอด
<?php
trait message1 {
  public function msg1() {
    echo "PHP OOP is fun! ";
  }

  public function msg2() {
    echo "Traits reduce code duplication! ";
  }

  public function msg3() {
    echo "Hello World!";
  }
}

class Welcome {
  use message1;
}

class Welcome2 {
  use message1;
}

$obj = new Welcome();
$obj->msg1();

echo "<br>";

$obj2 = new Welcome2();
$obj2->msg1();
$obj2->msg2();
$obj2->msg3();
?>
คำอธิบายโค้ด
Trait message1 มีเมธอดทั้งหมด 3 เมธอด
คลาส Welcome และ Welcome2 ต่างใช้ Trait เดียวกัน
ทั้งสองคลาสสามารถเรียกใช้เมธอดทั้งหมดของ Trait ได้
แต่แต่ละคลาสสามารถเลือกเรียกใช้เฉพาะเมธอดที่ต้องการได้
ผลลัพธ์
PHP OOP is fun!

PHP OOP is fun!
Traits reduce code duplication!
Hello World!
PHP - การใช้งานหลาย Traits (Using Multiple Traits)

ใน PHP คลาสหนึ่งสามารถใช้งาน Trait ได้มากกว่าหนึ่งตัว

หากต้องการใช้หลาย Trait ให้ใช้คำสั่ง use และคั่นชื่อ Trait ด้วยเครื่องหมายจุลภาค (,)

ตัวอย่างต่อไปนี้สร้าง Trait จำนวน 2 ตัว ได้แก่

message1
message2

โดย

คลาส Welcome ใช้ Trait เพียงตัวเดียว
คลาส Welcome2 ใช้ Trait ทั้งสองตัว
<?php
trait message1 {
  public function msg1() {
    echo "PHP OOP is fun! ";
  }
}

trait message2 {
  public function msg2() {
    echo "Traits reduce code duplication!";
  }
}

class Welcome {
  use message1;
}

class Welcome2 {
  use message1, message2;
}

$obj = new Welcome();
$obj->msg1();

echo "<br>";

$obj2 = new Welcome2();
$obj2->msg1();
$obj2->msg2();
?>
คำอธิบายโค้ด
สร้าง Trait จำนวน 2 ตัว คือ message1 และ message2
คลาส Welcome ใช้ Trait เพียงตัวเดียว
คลาส Welcome2 ใช้ทั้งสอง Trait พร้อมกัน
เมื่อสร้างออบเจ็กต์จากคลาส Welcome2 จะสามารถเรียกใช้เมธอดจาก Trait ทั้งสองตัวได้
ผลลัพธ์
PHP OOP is fun!

PHP OOP is fun!
Traits reduce code duplication!
ข้อดีของการใช้ Trait
ช่วยลดการเขียนโค้ดซ้ำ (Code Duplication)
สามารถนำเมธอดกลับมาใช้ซ้ำในหลายคลาสได้
เพิ่มความเป็นระเบียบของโค้ด
ช่วยให้การดูแลและแก้ไขโปรแกรมทำได้ง่ายขึ้น
คลาสหนึ่งสามารถใช้ Trait ได้หลายตัวพร้อมกัน
เป็นทางเลือกที่ยืดหยุ่นกว่าการใช้ Inheritance ในบางกรณี
สรุป
Trait เป็นกลไกสำหรับนำเมธอดกลับมาใช้ซ้ำในหลายคลาส
ประกาศด้วยคำสั่ง trait
นำไปใช้งานภายในคลาสด้วยคำสั่ง use
Trait สามารถมีทั้ง Methods และ Abstract Methods
เมธอดภายใน Trait สามารถกำหนด Access Modifier ได้ทุกประเภท ได้แก่ public, protected และ private
คลาสหนึ่งสามารถใช้งาน Trait ได้มากกว่าหนึ่งตัว
การใช้ Trait ช่วยลดการเขียนโค้ดซ้ำ ทำให้โค้ดมีความเป็นระเบียบ และสามารถนำกลับมาใช้ซ้ำได้อย่างมีประสิทธิภาพ