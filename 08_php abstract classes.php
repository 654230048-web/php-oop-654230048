PHP - Abstract Classes and Methods (คลาสและเมธอดแบบนามธรรม)

Abstract Class (คลาสแบบนามธรรม) คือคลาสที่มี Abstract Method (เมธอดแบบนามธรรม) อย่างน้อยหนึ่งเมธอด

Abstract Method คือเมธอดที่มีเพียงการประกาศ (Declaration) แต่ยังไม่มีการเขียนรายละเอียดการทำงาน (Implementation) ภายในคลาส Abstract โดยรายละเอียดการทำงานจะต้องถูกกำหนดในคลาสลูก (Child Class) ที่สืบทอดมาจากคลาสนั้น

วัตถุประสงค์ของ Abstract Class คือการกำหนดรูปแบบหรือมาตรฐานให้กับคลาสลูกทุกคลาส เพื่อให้คลาสลูกต้องสร้างเมธอดที่ถูกประกาศไว้ในคลาสแม่

การประกาศ Abstract Class หรือ Abstract Method ใช้คำสำคัญ abstract

ตัวอย่างการใช้งาน

ตัวอย่างต่อไปนี้เป็นการสร้างคลาส Car ซึ่งเป็น Abstract Class และมี Abstract Method ชื่อ intro()

<?php
// Abstract base class
abstract class Car {
  public $name;

  // Non-abstract method
  public function __construct($name) {
    $this->name = $name;
  }

  // Abstract method - forces child classes to implement it
  abstract public function intro();
}

// Child class that extends the abstract class
class Audi extends Car {
  public function intro() {
    return "German quality! I'm an $this->name!";
  }
}

// Child class that extends the abstract class
class Citroen extends Car {
  public function intro() {
    return "French extravagance! I'm a $this->name!";
  }
}

// Create objects of the child classes
$audi = new audi("Audi");
echo $audi->intro();
echo "<br>";

$citroen = new citroen("Citroen");
echo $citroen->intro();
?>
คำอธิบายโค้ด (Example Explained)
คลาส Car ถูกประกาศเป็น Abstract Class
ภายในคลาสมี Property ชื่อ $name
มี Constructor สำหรับกำหนดค่าเริ่มต้นให้กับ Property $name
เมธอด intro() ถูกประกาศเป็น Abstract Method จึงไม่มีรายละเอียดการทำงาน
คลาส Audi และ Citroen สืบทอดจากคลาส Car โดยใช้คำสั่ง extends
คลาสลูกทั้งสองต้องสร้างเมธอด intro() ขึ้นมาเอง หากไม่สร้างจะเกิดข้อผิดพลาด
เมื่อสร้างออบเจ็กต์จากคลาสลูก จะสามารถเรียกใช้เมธอด intro() ได้ตามรายละเอียดที่กำหนดไว้ในแต่ละคลาส
ผลลัพธ์
German quality! I'm an Audi!
French extravagance! I'm a Citroen!
ข้อกำหนดของ Abstract Class

เมื่อคลาสลูกสืบทอดจาก Abstract Class จะต้องปฏิบัติตามกฎดังต่อไปนี้

เมธอดของคลาสลูกต้องใช้ ชื่อเดียวกัน กับ Abstract Method ของคลาสแม่
ระดับการเข้าถึง (Access Modifier) ต้องมีสิทธิ์เท่ากันหรือมากกว่า
หากคลาสแม่กำหนดเป็น protected
คลาสลูกสามารถใช้ protected หรือ public
แต่ไม่สามารถใช้ private
จำนวนของ Required Arguments ต้องเท่ากัน
คลาสลูกสามารถเพิ่ม Optional Arguments ได้

กล่าวโดยสรุป

เมธอดของคลาสลูกต้องมีชื่อเดียวกับเมธอดในคลาสแม่
ระดับการเข้าถึงต้องเท่ากันหรือเปิดกว้างกว่า
จำนวนพารามิเตอร์ที่จำเป็นต้องเท่ากัน
สามารถเพิ่มพารามิเตอร์ที่เป็นค่าเริ่มต้น (Optional Arguments) ได้
PHP - Abstract Method ที่มี Argument

Abstract Method สามารถรับพารามิเตอร์ได้เช่นเดียวกับเมธอดทั่วไป

ตัวอย่าง

<?php
abstract class ParentClass {
  // Abstract method with an argument
  abstract protected function prefixName($name);
}

class ChildClass extends ParentClass {
  public function prefixName($name) {
    if ($name == "John Doe") {
      $prefix = "Mr.";
    } elseif ($name == "Jane Doe") {
      $prefix = "Mrs.";
    } else {
      $prefix = "";
    }
    return "$prefix $name";
  }
}

$class = new ChildClass;
echo $class->prefixName("John Doe");
echo "<br>";
echo $class->prefixName("Jane Doe");
echo "<br>";
echo $class->prefixName("Baby Doe");
?>
คำอธิบายโค้ด
คลาส ParentClass มี Abstract Method ชื่อ prefixName()
เมธอดนี้รับ Argument จำนวน 1 ตัว คือ $name
คลาส ChildClass สืบทอดจาก ParentClass
ภายในเมธอด prefixName() มีการตรวจสอบชื่อ แล้วกำหนดคำนำหน้าชื่อให้เหมาะสม
จากนั้นคืนค่าชื่อพร้อมคำนำหน้า
ผลลัพธ์
Mr. John Doe
Mrs. Jane Doe
Baby Doe
PHP - การเพิ่ม Optional Arguments ในคลาสลูก

คลาสลูกสามารถเพิ่ม Optional Arguments ได้ แม้ว่าจะไม่ได้ประกาศไว้ใน Abstract Method ของคลาสแม่

ตัวอย่าง

<?php
abstract class ParentClass {
  // Abstract method with an argument
  abstract protected function prefixName($name);
}

class ChildClass extends ParentClass {
  // The child class may define optional arguments that are not in the parent's abstract method
  public function prefixName($name, $separator = ".", $greet = "Dear") {
    if ($name == "John Doe") {
      $prefix = "Mr";
    } elseif ($name == "Jane Doe") {
      $prefix = "Mrs";
    } else {
      $prefix = "";
    }
    return "$greet $prefix$separator $name";
  }
}

$class = new ChildClass;
echo $class->prefixName("John Doe");
echo "<br>";
echo $class->prefixName("Jane Doe");
?>
คำอธิบายโค้ด
คลาสแม่กำหนดให้เมธอด prefixName() รับ Argument เพียง 1 ตัว
คลาสลูกเพิ่ม Optional Arguments อีก 2 ตัว ได้แก่
$separator
$greet
Optional Arguments มีค่าเริ่มต้นไว้แล้ว จึงไม่จำเป็นต้องส่งค่าทุกครั้ง
วิธีนี้ช่วยให้คลาสลูกสามารถเพิ่มความสามารถของเมธอดได้ โดยยังคงสอดคล้องกับข้อกำหนดของ Abstract Class
ผลลัพธ์
Dear Mr. John Doe
Dear Mrs. Jane Doe
สรุป
Abstract Class คือคลาสต้นแบบที่ไม่สามารถสร้างออบเจ็กต์ได้โดยตรง
Abstract Method เป็นเมธอดที่ประกาศไว้แต่ยังไม่มีรายละเอียดการทำงาน
คลาสลูกที่สืบทอดจาก Abstract Class จะต้องเขียนเมธอดของ Abstract Method ให้ครบทุกเมธอด
เมธอดของคลาสลูกต้องใช้ชื่อเดียวกัน มีระดับการเข้าถึงเท่ากันหรือเปิดกว้างกว่า และมีจำนวน Required Arguments เท่ากัน
คลาสลูกสามารถเพิ่ม Optional Arguments ได้
การใช้ Abstract Class ช่วยกำหนดมาตรฐานการทำงานของคลาสลูก ทำให้โครงสร้างโปรแกรมมีความเป็นระเบียบและง่ายต่อการพัฒนาในระยะยาว