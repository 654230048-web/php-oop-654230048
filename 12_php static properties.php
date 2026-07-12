PHP - Static Properties (คุณสมบัติแบบ Static)

คำสำคัญ static ใช้สำหรับสร้าง Static Properties (คุณสมบัติแบบสแตติก) ภายในคลาส

Static Property เป็น Property ที่สามารถเรียกใช้งานได้โดยตรง โดยไม่จำเป็นต้องสร้างออบเจ็กต์ (Object) จากคลาสก่อน

Static Property จะเป็นข้อมูลที่ใช้ร่วมกัน (Shared) สำหรับทุกออบเจ็กต์ที่สร้างจากคลาสเดียวกัน

การประกาศ Static Property (Declare a Static Property)

การประกาศ Static Property ภายในคลาส ใช้คำสำคัญ static

ตัวอย่าง

class ClassName {
  public static $statProp = "W3Schools";
}
การเรียกใช้งาน Static Property (Access a Static Property)

การเรียกใช้งาน Static Property ทำได้โดยระบุ

ชื่อคลาส
เครื่องหมาย :: (Scope Resolution Operator)
ชื่อ Property

รูปแบบการใช้งาน

ClassName::$statProp;
ตัวอย่างที่ 1 การเรียกใช้งาน Static Property

ตัวอย่างต่อไปนี้ประกาศ Static Property ชื่อ $value และเรียกใช้งานโดยตรงผ่านชื่อคลาส โดยไม่ต้องสร้างออบเจ็กต์

<?php
class pi {
  // static property
  public static $value = 3.14159;
}

// Get static property directly
echo pi::$value;
?>
คำอธิบายโค้ด (Example Explained)
สร้างคลาส pi
ภายในคลาสมี Static Property ชื่อ $value
กำหนดค่าเริ่มต้นเป็น 3.14159
ใช้คำสั่ง
pi::$value

เพื่อเรียกใช้งาน Property โดยตรง

ไม่จำเป็นต้องสร้างออบเจ็กต์ด้วยคำสั่ง new
ผลลัพธ์
3.14159
PHP - การใช้งาน Static Property เพิ่มเติม

คลาสหนึ่งสามารถมีทั้ง

Static Properties
Non-static Properties

อยู่ภายในคลาสเดียวกันได้

Static Property สามารถเรียกใช้งานจากเมธอดภายในคลาสเดียวกันได้ โดยใช้คำสำคัญ self

ตัวอย่าง

<?php
class pi {
  public static $value = 3.14159;

  public function staticValue() {
    return self::$value;
  }
}

$pi = new pi();
echo $pi->staticValue();
?>
คำอธิบายโค้ด (Example Explained)
คลาส pi มี Static Property ชื่อ $value
เมธอด staticValue() ใช้คำสั่ง
self::$value

เพื่อเรียกใช้งาน Static Property ภายในคลาสเดียวกัน

สร้างออบเจ็กต์ $pi
เรียกใช้เมธอด staticValue()
เมธอดจะคืนค่าของ Static Property
ผลลัพธ์
3.14159
การเรียกใช้งาน Static Property จากคลาสลูก

หากคลาสลูกสืบทอดจากคลาสแม่ สามารถเรียกใช้งาน Static Property ของคลาสแม่ได้ โดยใช้คำสำคัญ parent

ตัวอย่าง

<?php
class pi {
  public static $value = 3.14159;
}

class x extends pi {
  public function xStatic() {
    return parent::$value;
  }
}

// Get value of static property directly via child class
echo x::$value;

// or get value of static property via xStatic() method
$x = new x();
echo $x->xStatic();
?>
คำอธิบายโค้ด (Example Explained)
คลาส pi มี Static Property ชื่อ $value
คลาส x สืบทอดจากคลาส pi
ภายในเมธอด xStatic() ใช้คำสั่ง
parent::$value

เพื่อเรียกใช้งาน Static Property ของคลาสแม่

สามารถเรียกใช้งานผ่านชื่อคลาสลูกได้โดยตรง
x::$value
หรือเรียกผ่านเมธอด xStatic()
ผลลัพธ์
3.141593.14159

หมายเหตุ: ผลลัพธ์ทั้งสองค่าจะต่อกัน เนื่องจากไม่มีการขึ้นบรรทัดใหม่ (<br>) หรือเว้นวรรคในการแสดงผล หากต้องการให้อ่านง่ายสามารถเพิ่ม <br> หรือช่องว่างระหว่างคำสั่ง echo ได้

ข้อดีของ Static Properties
สามารถเรียกใช้งานได้โดยไม่ต้องสร้างออบเจ็กต์
ใช้เก็บข้อมูลที่ต้องใช้ร่วมกันในทุกออบเจ็กต์ของคลาส
ลดการใช้หน่วยความจำ เนื่องจากข้อมูลมีเพียงชุดเดียว
เหมาะสำหรับข้อมูลคงที่ เช่น ค่าคงที่ทางคณิตศาสตร์ ตัวนับจำนวนออบเจ็กต์ หรือค่าการตั้งค่าของระบบ
เปรียบเทียบ Static Property และ Non-static Property
Static Property	Non-static Property
ใช้ร่วมกันทุกออบเจ็กต์	แต่ละออบเจ็กต์มีข้อมูลของตนเอง
เรียกผ่าน ClassName::$property	เรียกผ่าน $object->property
ไม่จำเป็นต้องสร้าง Object	ต้องสร้าง Object ก่อน
ใช้ self::$property ภายในคลาส	ใช้ $this->property ภายในคลาส
สรุป
Static Property คือ Property ที่ใช้ร่วมกันภายในคลาส และสามารถเรียกใช้งานได้โดยไม่ต้องสร้างออบเจ็กต์
ประกาศด้วยคำสำคัญ static
เรียกใช้งานผ่าน ClassName::$property
ภายในคลาสสามารถเรียกใช้ด้วย self::$property
ภายในคลาสลูกสามารถเรียกใช้ Static Property ของคลาสแม่ด้วย parent::$property
Static Property เหมาะสำหรับเก็บข้อมูลที่ใช้ร่วมกันทั้งคลาส เช่น ค่าคงที่ ตัวนับ หรือข้อมูลการตั้งค่าที่ไม่ขึ้นกับออบเจ็กต์แต่ละตัว