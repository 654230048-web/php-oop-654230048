PHP - Static Methods (เมธอดแบบ Static)

คำสำคัญ static ใช้สำหรับสร้าง Static Methods (เมธอดแบบสแตติก) และ Static Properties (คุณสมบัติแบบสแตติก)

Static Method เป็นเมธอดที่สามารถเรียกใช้งานได้โดยตรง โดยไม่จำเป็นต้องสร้างออบเจ็กต์ (Object) จากคลาสก่อน

การประกาศ Static Method (Declare a Static Method)

การสร้าง Static Method ภายในคลาส ใช้คำสำคัญ static

ตัวอย่าง

class ClassName {
  public static function staticMethod() {
    echo "Hello World!";
  }
}
การเรียกใช้งาน Static Method (Access a Static Method)

การเรียกใช้ Static Method ทำได้โดยระบุ

ชื่อคลาส
เครื่องหมาย :: (Scope Resolution Operator)
ชื่อเมธอด

รูปแบบการใช้งาน

ClassName::staticMethod();
ตัวอย่างที่ 1 การเรียกใช้ Static Method

ตัวอย่างต่อไปนี้ประกาศ Static Method ชื่อ welcome() และเรียกใช้งานโดยตรงผ่านชื่อคลาส โดยไม่ต้องสร้างออบเจ็กต์

<?php
class greeting {
  // static method
  public static function welcome() {
    echo "Hello World!";
  }
}

// Call static method directly
greeting::welcome();
?>
คำอธิบายโค้ด (Example Explained)
สร้างคลาส greeting
ภายในคลาสมี Static Method ชื่อ welcome()
ใช้คำสั่ง
greeting::welcome();

เพื่อเรียกใช้งานเมธอดโดยตรง

ไม่จำเป็นต้องใช้คำสั่ง new greeting()
ผลลัพธ์
Hello World!
ตัวอย่างที่ 2 Static Method ที่รับพารามิเตอร์

Static Method สามารถรับพารามิเตอร์และคืนค่ากลับได้เหมือนเมธอดทั่วไป

<?php
class calc {
  // static method
  public static function sum($x, $y) {
    return $x * $y;
  }
}

// Call static method
$res = calc::sum(6, 4);
echo $res;
?>
คำอธิบายโค้ด
สร้างคลาส calc
สร้าง Static Method ชื่อ sum()
เมธอดรับพารามิเตอร์ 2 ตัว คือ $x และ $y
ภายในเมธอดนำค่าทั้งสองมาคูณกัน
ใช้
calc::sum(6,4);

เพื่อเรียกใช้งานเมธอด

ผลลัพธ์
24
PHP - การใช้งาน Static Method เพิ่มเติม

คลาสหนึ่งสามารถมีทั้ง

Static Methods
Non-static Methods

อยู่ภายในคลาสเดียวกันได้

เมธอดแบบ Static สามารถเรียกใช้จากเมธอดอื่นภายในคลาสเดียวกันได้ โดยใช้คำสำคัญ self

ตัวอย่าง

<?php
class greeting {
  // static method
  public static function welcome() {
    echo "Hello World!";
  }

  // non-static method
  public function __construct() {
    self::welcome();
  }
}

new greeting();
?>
คำอธิบายโค้ด
สร้าง Static Method ชื่อ welcome()
Constructor เป็นเมธอดปกติ (Non-static)
ภายใน Constructor ใช้
self::welcome();

เพื่อเรียก Static Method ของคลาสเดียวกัน

เมื่อสร้างออบเจ็กต์
new greeting();

Constructor จะทำงานและเรียก welcome() โดยอัตโนมัติ

ผลลัพธ์
Hello World!
การเรียก Static Method จากคลาสอื่น

Static Method สามารถเรียกใช้งานจากคลาสอื่นได้ หากเมธอดนั้นถูกกำหนดเป็น public

ตัวอย่าง

<?php
class A {
  public static function welcome() {
    echo "Hello World!";
  }
}

class B {
  public function message() {
    A::welcome();
  }
}

$obj = new B();
echo $obj -> message();
?>
คำอธิบายโค้ด
คลาส A มี Static Method ชื่อ welcome()
คลาส B มีเมธอด message()
ภายในเมธอด message() เรียกใช้
A::welcome();

ซึ่งเป็น Static Method ของคลาส A

ผลลัพธ์
Hello World!
การเรียก Static Method จากคลาสแม่

หากคลาสลูกสืบทอดจากคลาสแม่ สามารถเรียกใช้ Static Method ของคลาสแม่ได้ โดยใช้คำสำคัญ parent

เมธอดที่เรียกสามารถเป็น

public
protected

ตัวอย่าง

<?php
class domain {
  protected static function getWebsiteName() {
    return "W3Schools.com";
  }
}

class domainW3 extends domain {
  public $websiteName;

  public function __construct() {
    $this->websiteName = parent::getWebsiteName();
  }
}

$domainW3 = new domainW3;

echo $domainW3 -> websiteName;
?>
คำอธิบายโค้ด
คลาส domain มี Protected Static Method ชื่อ getWebsiteName()
คลาส domainW3 สืบทอดจาก domain
ภายใน Constructor ใช้
parent::getWebsiteName();

เพื่อเรียกใช้งาน Static Method ของคลาสแม่

ค่าที่ได้ถูกเก็บไว้ใน Property websiteName
ผลลัพธ์
W3Schools.com
ข้อดีของ Static Methods
สามารถเรียกใช้งานได้โดยไม่ต้องสร้างออบเจ็กต์
เหมาะสำหรับเมธอดที่ไม่ต้องใช้ข้อมูลของออบเจ็กต์
ช่วยลดการใช้หน่วยความจำ เนื่องจากไม่จำเป็นต้องสร้างอินสแตนซ์ของคลาส
ใช้สำหรับเมธอดช่วยคำนวณ (Utility Methods) หรือเมธอดที่ใช้ร่วมกันทั่วทั้งโปรแกรม
เปรียบเทียบ Static Method และ Non-static Method
Static Method	Non-static Method
ไม่ต้องสร้าง Object	ต้องสร้าง Object ก่อน
เรียกใช้ผ่าน ClassName::method()	เรียกใช้ผ่าน $object->method()
ไม่สามารถใช้ $this ได้	สามารถใช้ $this ได้
เหมาะกับเมธอดที่ไม่ขึ้นกับข้อมูลของออบเจ็กต์	เหมาะกับเมธอดที่ทำงานกับข้อมูลของออบเจ็กต์
สรุป
Static Method คือเมธอดที่สามารถเรียกใช้งานได้โดยไม่ต้องสร้างออบเจ็กต์
ประกาศด้วยคำสำคัญ static
เรียกใช้งานผ่าน ClassName::MethodName()
ภายในคลาสเดียวกันสามารถเรียกใช้ได้ด้วย self::
ภายในคลาสลูกสามารถเรียกใช้ Static Method ของคลาสแม่ได้ด้วย parent::
Static Method เหมาะสำหรับเมธอดที่ไม่ต้องอาศัยข้อมูลของออบเจ็กต์ และสามารถใช้ร่วมกันได้ทั้งโปรแกรม