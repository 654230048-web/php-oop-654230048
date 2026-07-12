PHP - Access Modifiers (ตัวกำหนดสิทธิ์การเข้าถึง)

Access Modifiers หรือ Visibility Keywords เป็นตัวกำหนดระดับการเข้าถึงของ Properties และ Methods ภายในคลาส เพื่อควบคุมว่าสมาชิกของคลาสสามารถถูกเรียกใช้งานจากที่ใดได้บ้าง

ในภาษา PHP มี Access Modifiers ทั้งหมด 3 ประเภท ได้แก่

public - สามารถเข้าถึง Properties หรือ Methods ได้จากทุกที่ ทั้งภายในและภายนอกคลาส (เป็นค่าเริ่มต้น)
protected - สามารถเข้าถึงได้ภายในคลาสเดียวกัน และคลาสที่สืบทอด (Child Class)
private - สามารถเข้าถึงได้เฉพาะภายในคลาสที่ประกาศไว้เท่านั้น

หมายเหตุ

หากไม่ได้ระบุ Access Modifier ให้กับ Property หรือ Method ภาษา PHP จะกำหนดให้เป็น public โดยอัตโนมัติ

Public Access Modifier

ตัวกำหนดสิทธิ์ public อนุญาตให้สามารถเข้าถึง Properties หรือ Methods ได้จากทุกที่ ไม่ว่าจะเป็นภายในคลาสหรือภายนอกคลาส

ตัวอย่างต่อไปนี้ แสดงให้เห็นว่า Property $name และ Method get_details() สามารถเรียกใช้งานจากภายนอกคลาสได้

<?php
class Fruit {
  public $name;

  public function get_details() {
    echo "Name: " . $this->name . ".";
  }
}

$apple = new Fruit();
$apple->name = "Apple"; // Can be accessed directly
$apple->get_details();
?>
คำอธิบายโค้ด
Property $name ถูกกำหนดเป็น public
สามารถกำหนดค่าให้ $apple->name ได้โดยตรงจากภายนอกคลาส
Method get_details() ก็ถูกกำหนดเป็น public จึงสามารถเรียกใช้งานจากภายนอกคลาสได้เช่นกัน
ผลลัพธ์
Name: Apple.
Private Access Modifier

ตัวกำหนดสิทธิ์ private อนุญาตให้เข้าถึง Properties หรือ Methods ได้เฉพาะภายในคลาสที่ประกาศไว้เท่านั้น

ตัวอย่างต่อไปนี้ Property $name ถูกกำหนดเป็น private จึงไม่สามารถเข้าถึงจากภายนอกคลาสได้

<?php
class Fruit {
  private $name;

  public function get_details() {
    echo "Name: " . $this->name . ".";
  }
}

$apple = new Fruit();
$apple->name = "Apple"; // Error: Cannot access private property
$apple->get_details();
?>
คำอธิบายโค้ด
Property $name ถูกกำหนดเป็น private
การกำหนดค่าโดยใช้ $apple->name = "Apple"; จะเกิดข้อผิดพลาด
Property นี้สามารถใช้งานได้เฉพาะภายในคลาส Fruit เท่านั้น
ผลลัพธ์
Fatal error:
Cannot access private property Fruit::$name
Protected Access Modifier

ตัวกำหนดสิทธิ์ protected อนุญาตให้เข้าถึง Properties หรือ Methods ได้ภายในคลาส และคลาสที่สืบทอด (Child Class)

ตัวอย่างต่อไปนี้ Property $name ถูกกำหนดเป็น protected จึงไม่สามารถเข้าถึงจากภายนอกคลาสได้

<?php
class Fruit {
  protected $name;

  public function get_details() {
    echo "Name: " . $this->name . ".";
  }
}

$apple = new Fruit();
$apple->name = "Apple"; // Error: Cannot access protected property
$apple->get_details();
?>
คำอธิบายโค้ด
Property $name ถูกกำหนดเป็น protected
ไม่สามารถกำหนดค่าจากภายนอกคลาสได้
สามารถใช้งานได้เฉพาะภายในคลาส Fruit หรือคลาสที่สืบทอดจาก Fruit
ผลลัพธ์
Fatal error:
Cannot access protected property Fruit::$name
การใช้งาน Protected กับ Child Class

ตัวอย่างต่อไปนี้ แสดงให้เห็นว่า แม้ Property $name จะเป็น protected และไม่สามารถเข้าถึงจากภายนอกคลาสได้ แต่ยังสามารถเข้าถึงได้ภายในคลาสลูก (Apple) ที่สืบทอดมาจากคลาส Fruit

<?php
class Fruit {
  protected $name;

  public function setType($name) {
    $this->name = $name;
  }
}

class Apple extends Fruit {
  public function getType() {
    echo "Name: " . $this->name . ".";
  }
}

$apple = new Apple();
$apple->setType("Apple");
//echo $apple->name; // Error: Cannot access protected property
echo $apple->getType(); // Output: Name: Apple.
?>
คำอธิบายโค้ด
คลาส Apple ใช้คำสั่ง extends Fruit เพื่อสืบทอดคุณสมบัติจากคลาส Fruit
Property $name ถูกกำหนดเป็น protected
ภายนอกคลาสยังไม่สามารถเข้าถึง $name ได้โดยตรง
แต่ภายในคลาส Apple สามารถเรียกใช้งาน $this->name ได้ เพราะเป็นคลาสที่สืบทอดจาก Fruit
เมธอด setType() ใช้กำหนดค่าให้ Property $name
เมธอด getType() ใช้แสดงค่าของ Property $name
ผลลัพธ์
Name: Apple.
เปรียบเทียบ Access Modifiers
Access Modifier	ภายในคลาส	Child Class	ภายนอกคลาส
public	✅	✅	✅
protected	✅	✅	❌
private	✅	❌	❌
สรุป
public สามารถเข้าถึงได้จากทุกที่ ทั้งภายในและภายนอกคลาส
protected สามารถเข้าถึงได้ภายในคลาส และคลาสที่สืบทอดจากคลาสนั้น
private สามารถเข้าถึงได้เฉพาะภายในคลาสที่ประกาศไว้เท่านั้น
หากไม่ได้ระบุ Access Modifier ภาษา PHP จะกำหนดให้เป็น public โดยอัตโนมัติ
การเลือกใช้ Access Modifier ที่เหมาะสมช่วยเพิ่มความปลอดภัยของข้อมูล และทำให้โครงสร้างโปรแกรมเป็นระเบียบและดูแลรักษาได้ง่ายขึ้น