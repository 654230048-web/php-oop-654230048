PHP - Namespaces

Namespace (เนมสเปซ) เป็นคุณสมบัติของภาษา PHP ที่ใช้สำหรับ ป้องกันการตั้งชื่อซ้ำ (Naming Conflicts) ระหว่าง

Classes
Interfaces
Functions
Constants

Namespace ช่วยจัดกลุ่มโค้ดที่เกี่ยวข้องให้อยู่ภายใต้ชื่อเดียวกัน ทำให้สามารถหลีกเลี่ยงปัญหาการใช้ชื่อซ้ำได้ โดยเฉพาะเมื่อโปรแกรมมีขนาดใหญ่ หรือมีการใช้งานโค้ดจากหลายแหล่ง (Libraries หรือ Packages)

เหตุผลที่ควรใช้ Namespaces

การใช้ Namespace มีข้อดีหลายประการ ได้แก่

ช่วยป้องกันการตั้งชื่อซ้ำของคลาส ฟังก์ชัน หรือค่าคงที่
ช่วยจัดระเบียบโค้ดให้เป็นหมวดหมู่ตามหน้าที่
แยกโค้ดของผู้พัฒนาออกจากโค้ดของไลบรารีภายนอก
อนุญาตให้สามารถใช้ชื่อคลาสเดียวกันได้ หากอยู่คนละ Namespace

ตัวอย่างเช่น

สมมติว่ามีชุดคลาสเกี่ยวกับ ตาราง HTML

Table
Row
Cell

และมีอีกชุดคลาสเกี่ยวกับ เฟอร์นิเจอร์

Table
Chair
Bed

หากไม่มี Namespace จะเกิดปัญหาที่มีคลาสชื่อ Table ซ้ำกัน

Namespace จึงช่วยแยกคลาสทั้งสองชุดออกจากกัน เช่น

Html\Table
Furniture\Table

ทำให้สามารถใช้งานทั้งสองคลาสได้โดยไม่เกิดความสับสน

การประกาศ Namespace (Declaring a Namespace)

Namespace จะต้องประกาศไว้ บรรทัดแรกของไฟล์ PHP โดยใช้คำสำคัญ namespace ตามด้วยชื่อของ Namespace

ตัวอย่าง

<?php
namespace Html;
?>

หมายเหตุ

การประกาศ Namespace จะต้องเป็นคำสั่งแรกของไฟล์ PHP หากมีคำสั่งอื่นอยู่ก่อน จะทำให้เกิดข้อผิดพลาด

ตัวอย่างที่ไม่ถูกต้อง

<?php
echo "Hello World!";
namespace Html;
...
?>

เมื่อประกาศ Namespace แล้ว

Classes, Interfaces, Functions และ Constants ทั้งหมดภายในไฟล์นั้น จะอยู่ภายใต้ Namespace ที่กำหนด

ตัวอย่างการประกาศ Namespace

ตัวอย่างต่อไปนี้สร้างคลาส Table ภายใต้ Namespace Html

<?php
namespace Html;

class Table {
  public $title = "";
  public $rows = 0;

  public function info() {
    echo "<p>$this->title has $this->rows rows.</p>";
  }
}

$table = new \Html\Table();
$table->title = "My table";
$table->rows = 5;
?>

<!DOCTYPE html>
<html>
<body>

<?php
$table->info();
?>

</body>
</html>
คำอธิบายโค้ด (Example Explained)
ประกาศ Namespace ชื่อ Html
สร้างคลาส Table
คลาสมี Property
$title
$rows
เมธอด info() ใช้แสดงชื่อของตารางและจำนวนแถว
สร้างออบเจ็กต์ด้วย
new \Html\Table()

เพื่อระบุว่าเป็นคลาส Table ภายใต้ Namespace Html

ผลลัพธ์
My table has 5 rows.
Nested Namespace

PHP รองรับการสร้าง Namespace แบบซ้อนกัน (Nested Namespace)

ตัวอย่าง

<?php
namespace Code\Html;
?>

ตัวอย่างนี้เป็นการสร้าง Namespace ชื่อ

Code\Html

ซึ่งเหมาะสำหรับการจัดกลุ่มโค้ดให้ละเอียดมากขึ้น

การใช้งาน Namespace (Using Namespaces)

หลังจากประกาศ Namespace แล้ว

โค้ดทั้งหมดในไฟล์จะทำงานภายใต้ Namespace นั้น

หากต้องการเรียกใช้งานคลาสจาก Namespace อื่น ต้องระบุชื่อ Namespace นำหน้าชื่อคลาส

ตัวอย่าง

<?php
$table = new Html\Table();
$row = new Html\Row();
?>
คำอธิบายโค้ด
สร้างออบเจ็กต์ของคลาส Table
สร้างออบเจ็กต์ของคลาส Row
ทั้งสองคลาสอยู่ภายใต้ Namespace Html
การใช้งาน Namespace ภายใน Namespace เดียวกัน

หากโค้ดอยู่ภายใน Namespace เดียวกัน ไม่จำเป็นต้องระบุชื่อ Namespace ทุกครั้ง

ตัวอย่าง

<?php
namespace Html;

$table = new Table();
$row = new Row();
?>
คำอธิบายโค้ด
ไฟล์นี้อยู่ภายใต้ Namespace Html
จึงสามารถเรียกใช้คลาส Table และ Row ได้โดยตรง
ไม่ต้องเขียน
Html\Table
Html\Row

ทุกครั้ง

Namespace Alias

PHP สามารถกำหนด ชื่อย่อ (Alias) ให้กับ Namespace หรือ Class เพื่อให้เขียนโค้ดได้สั้นลง

ใช้คำสำคัญ use

ตัวอย่างที่ 1 กำหนด Alias ให้ Namespace
<?php
use Html as H;

$table = new H\Table();
?>
คำอธิบายโค้ด
ใช้คำสั่ง
use Html as H;

เพื่อกำหนดให้

Html

มีชื่อย่อเป็น

H

จึงสามารถสร้างออบเจ็กต์ได้ด้วย

new H\Table();
ตัวอย่างที่ 2 กำหนด Alias ให้ Class
<?php
use Html\Table as T;

$table = new T();
?>
คำอธิบายโค้ด
ใช้คำสั่ง
use Html\Table as T;

เพื่อกำหนดให้คลาส

Html\Table

มีชื่อย่อเป็น

T

ทำให้สามารถสร้างออบเจ็กต์ได้ด้วย

new T();

โดยไม่ต้องเขียนชื่อ Namespace เต็มทุกครั้ง

ข้อดีของการใช้ Namespace
ป้องกันปัญหาการตั้งชื่อคลาส ฟังก์ชัน หรือค่าคงที่ซ้ำกัน
ช่วยจัดโครงสร้างโปรแกรมให้เป็นหมวดหมู่
รองรับการใช้งานไลบรารีหลายตัวพร้อมกัน
ทำให้โปรแกรมขนาดใหญ่ดูแลรักษาได้ง่าย
สามารถสร้าง Alias เพื่อให้เขียนโค้ดได้สั้นและอ่านง่ายขึ้น
สรุป
Namespace ใช้สำหรับจัดกลุ่ม Classes, Interfaces, Functions และ Constants เพื่อป้องกันการตั้งชื่อซ้ำ
ประกาศด้วยคำสั่ง namespace และต้องอยู่บรรทัดแรกของไฟล์ PHP
หากต้องการเรียกใช้งานคลาสจาก Namespace อื่น ต้องระบุชื่อ Namespace นำหน้าชื่อคลาส
PHP รองรับ Nested Namespace เพื่อจัดกลุ่มโค้ดหลายระดับ
สามารถใช้คำสั่ง use เพื่อสร้าง Alias ให้กับ Namespace หรือ Class ทำให้โค้ดสั้นและอ่านง่าย
การใช้ Namespace ช่วยให้โปรแกรมมีโครงสร้างที่เป็นระเบียบ ลดปัญหาการชนกันของชื่อ และเหมาะสำหรับการพัฒนาโปรแกรมขนาดใหญ่หรือการใช้งานร่วมกับไลบรารีภายนอก