PHP OOP Classes and Objects
Class และ Object ใน PHP OOP

Class (คลาส) คือแม่แบบ (Template) สำหรับสร้างออบเจ็กต์ (Object) โดยใช้กำหนดโครงสร้างของข้อมูล (Properties) และพฤติกรรมหรือการทำงาน (Methods) ของออบเจ็กต์

Object (ออบเจ็กต์) คืออินสแตนซ์ (Instance) ที่ถูกสร้างขึ้นจากคลาส ซึ่งเป็นการนำแม่แบบของคลาสมาใช้งานจริง

การสร้าง Class (Define a Class)

การสร้างคลาสในภาษา PHP ใช้คำสั่ง class ตามด้วยชื่อคลาส และใช้วงเล็บปีกกา { } ครอบเนื้อหาภายในคลาส โดยภายในสามารถประกอบด้วย Properties และ Methods

ตัวอย่างด้านล่างเป็นการสร้างคลาสชื่อ Fruit ซึ่งมีคุณสมบัติ ได้แก่ name และ color พร้อมทั้งมีเมธอดสำหรับกำหนดค่าและแสดงผลข้อมูลของผลไม้

<?php
class Fruit {
  // Properties
  public $name;
  public $color;

  // Method to set the properties
  function set_details($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }

  // Method to display the properties
  function get_details() {
    echo "Name: " . $this->name . ". Color: " . $this->color .".<br>";
  }
}
?>
คำอธิบายโค้ด
class Fruit ใช้ประกาศคลาสชื่อ Fruit
public $name และ public $color เป็น Properties สำหรับเก็บข้อมูลชื่อและสีของผลไม้
set_details() เป็นเมธอดที่ใช้กำหนดค่าของ Properties
get_details() เป็นเมธอดที่ใช้แสดงค่าของ Properties ออกทางหน้าจอ
$this หมายถึงออบเจ็กต์ปัจจุบันที่กำลังเรียกใช้งานเมธอดนั้น

หมายเหตุ

Properties คือ ตัวแปรที่อยู่ภายในคลาส ใช้สำหรับเก็บข้อมูลของออบเจ็กต์
Methods คือ ฟังก์ชันที่อยู่ภายในคลาส ใช้กำหนดการทำงานของออบเจ็กต์
คำสำคัญ $this ใช้ภายในเมธอดเพื่ออ้างอิงถึง Properties และ Methods ของออบเจ็กต์ปัจจุบัน
การสร้าง Object (Define Objects)

คลาสจะยังไม่สามารถใช้งานได้หากไม่มีการสร้างออบเจ็กต์

เราสามารถสร้างออบเจ็กต์ (Instance) ได้หลายตัวจากคลาสเดียวกัน โดยออบเจ็กต์แต่ละตัวจะได้รับ Properties และ Methods เหมือนกัน แต่สามารถเก็บค่าของข้อมูลแตกต่างกันได้

การสร้างออบเจ็กต์ใน PHP ใช้คำสั่ง new

ตัวอย่างด้านล่างเป็นการสร้างออบเจ็กต์จำนวน 2 ตัว ได้แก่ $apple และ $banana จากคลาส Fruit

<?php
class Fruit {
  public $name;
  public $color;

  function set_details($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }

  function get_details() {
    echo "Name: " . $this->name . ". Color: " . $this->color .".<br>";
  }
}

// Create an object named $apple from the Fruit class
$apple = new Fruit();
$apple->set_details('Apple', 'Red'); // Set property values
$apple->get_details(); // Get output

// Create an object named $banana from the Fruit class
$banana = new Fruit();
$banana->set_details('Banana', 'Yellow'); // Set property values
$banana->get_details(); // Get output
?>
คำอธิบายโค้ด
new Fruit() ใช้สร้างออบเจ็กต์จากคลาส Fruit
ตัวแปร $apple และ $banana เป็นออบเจ็กต์ที่ถูกสร้างขึ้น
set_details() ใช้กำหนดค่าของชื่อและสีให้กับออบเจ็กต์
get_details() ใช้แสดงข้อมูลของออบเจ็กต์ออกทางหน้าจอ
ผลลัพธ์
Name: Apple. Color: Red.
Name: Banana. Color: Yellow.

แม้ว่าจะสร้างจากคลาสเดียวกัน แต่ $apple และ $banana สามารถมีค่าของ Properties แตกต่างกันได้

PHP - instanceof

PHP มีคำสั่ง instanceof สำหรับตรวจสอบว่าออบเจ็กต์ที่สร้างขึ้นเป็นออบเจ็กต์ของคลาสที่กำหนดหรือไม่

ตัวอย่าง

<?php
$apple = new Fruit();
var_dump($apple instanceof Fruit);
?>
คำอธิบายโค้ด
instanceof ใช้ตรวจสอบประเภทของออบเจ็กต์
หาก $apple ถูกสร้างมาจากคลาส Fruit จะคืนค่าเป็น true
หากไม่ได้สร้างจากคลาสดังกล่าว จะคืนค่าเป็น false
ผลลัพธ์
bool(true)
สรุป
Class คือแม่แบบสำหรับสร้างออบเจ็กต์
Object คือสิ่งที่ถูกสร้างขึ้นจากคลาส
Properties ใช้เก็บข้อมูลของออบเจ็กต์
Methods ใช้กำหนดการทำงานของออบเจ็กต์
ใช้คำสั่ง new เพื่อสร้างออบเจ็กต์จากคลาส
ใช้ $this เพื่ออ้างอิงถึง Properties และ Methods ของออบเจ็กต์ปัจจุบัน
ใช้ instanceof เพื่อตรวจสอบว่าออบเจ็กต์เป็นอินสแตนซ์ของคลาสที่กำหนดหรือไม่