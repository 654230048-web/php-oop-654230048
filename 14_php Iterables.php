PHP - Iterables

ในภาษา PHP คำว่า Iterable หมายถึง ข้อมูลที่สามารถวนลูป (Loop) ด้วยคำสั่ง foreach() ได้

ชนิดข้อมูล iterable ถูกเพิ่มเข้ามาใน PHP 7.1 และสามารถใช้เป็น

ชนิดข้อมูลของ พารามิเตอร์ (Function Arguments)
ชนิดข้อมูลของ ค่าที่ส่งกลับ (Return Type)

ข้อมูลที่เป็น Iterable สามารถเป็นได้ทั้ง

Array
Object ที่มีการใช้งาน Iterator Interface
PHP - การใช้งาน Iterables

คำสำคัญ iterable สามารถใช้เป็นชนิดข้อมูลของพารามิเตอร์ หรือชนิดข้อมูลของค่าที่ส่งกลับจากฟังก์ชันได้

ตัวอย่างที่ 1 Function Parameter แบบ Iterable
<?php
function printIterable(iterable $x) {
  foreach($x as $item) {
    echo $item;
  }
}

// Called with an array:
printIterable(["a", "b", "c"]);

// Called with an object:
$iterator = new ArrayIterator(["d", "e", "f"]);
printIterable($iterator);
?>
คำอธิบายโค้ด (Example Explained)
ฟังก์ชัน printIterable() รับข้อมูลชนิด iterable
ภายในฟังก์ชันใช้คำสั่ง foreach() เพื่อวนลูปแสดงข้อมูล
ฟังก์ชันสามารถรับข้อมูลได้ทั้ง
Array
Object ที่เป็น Iterator
ผลลัพธ์
abc
def
ตัวอย่างที่ 2 Return Type แบบ Iterable
<?php
function getIterable(): iterable {
  return ["a", "b", "c"];
}

foreach(getIterable() as $item) {
  echo $item;
}
?>
คำอธิบายโค้ด (Example Explained)
ฟังก์ชัน getIterable() กำหนดชนิดข้อมูลที่ส่งกลับเป็น iterable
ภายในฟังก์ชันส่งกลับ Array
สามารถนำค่าที่ส่งกลับมาใช้กับ foreach() ได้ทันที
ผลลัพธ์
abc
PHP - การสร้าง Iterables

ข้อมูลที่เป็น Iterable ใน PHP สามารถสร้างได้หลายรูปแบบ โดยที่นิยมใช้งานมี 2 ประเภท คือ

1. Arrays

Array ทุกตัวในภาษา PHP ถือว่าเป็น Iterable

ดังนั้น Array ทุกตัวสามารถส่งเข้าไปยังฟังก์ชันที่รับชนิดข้อมูล iterable ได้ทันที

ตัวอย่าง

$letters = ["a", "b", "c"];
2. Iterators

Object ที่มีการใช้งาน Iterator Interface

ก็สามารถใช้เป็น Iterable ได้เช่นกัน

Iterator เป็นออบเจ็กต์ที่ใช้จัดเก็บรายการข้อมูล และมีเมธอดสำหรับควบคุมการวนลูปภายในรายการนั้น

Iterator จะมีตัวชี้ (Pointer) สำหรับระบุตำแหน่งของข้อมูลปัจจุบัน และแต่ละรายการจะมี Key สำหรับอ้างอิงข้อมูล

เมธอดที่จำเป็นของ Iterator Interface

คลาสที่ implements Iterator Interface จะต้องสร้างเมธอดต่อไปนี้ให้ครบ

Method	หน้าที่
current()	คืนค่าข้อมูลที่ Pointer กำลังชี้อยู่
key()	คืนค่า Key ของข้อมูลปัจจุบัน
next()	เลื่อน Pointer ไปยังข้อมูลตัวถัดไป
rewind()	เลื่อน Pointer กลับไปยังข้อมูลตัวแรก
valid()	ตรวจสอบว่า Pointer ยังชี้ข้อมูลที่ถูกต้องหรือไม่ หากไม่มีข้อมูลจะคืนค่า false
ตัวอย่างการสร้าง Iterator

ตัวอย่างต่อไปนี้เป็นการสร้างคลาส MyIterator ที่ implements Iterator Interface

<?php
// Create an Iterator
class MyIterator implements Iterator {
  private $items = [];
  private $pointer = 0;

  public function __construct($items) {
    // array_values() makes sure that the keys are numbers
    $this->items = array_values($items);
  }

  public function current() {
    return $this->items[$this->pointer];
  }

  public function key() {
    return $this->pointer;
  }

  public function next() {
    $this->pointer++;
  }

  public function rewind() {
    $this->pointer = 0;
  }

  public function valid() {
    // count() indicates how many items are in the list
    return $this->pointer < count($this->items);
  }
}

// A function that uses iterables
function printIterable(iterable $myIterable) {
  foreach($myIterable as $item) {
    echo $item;
  }
}

// Use the iterator as an iterable
$iterator = new MyIterator(["a", "b", "c"]);
printIterable($iterator);
?>
คำอธิบายโค้ด (Example Explained)
สร้างคลาส MyIterator
คลาสนี้ implements Iterator Interface
มี Property
$items สำหรับเก็บข้อมูล
$pointer สำหรับเก็บตำแหน่งปัจจุบัน
Constructor รับ Array แล้วใช้ array_values() เพื่อจัดเรียง Key ใหม่
เมธอด current() คืนค่าของข้อมูลปัจจุบัน
เมธอด key() คืนค่า Key ของข้อมูล
เมธอด next() เลื่อนไปยังข้อมูลตัวถัดไป
เมธอด rewind() กลับไปยังข้อมูลตัวแรก
เมธอด valid() ตรวจสอบว่ายังมีข้อมูลให้วนลูปหรือไม่
ฟังก์ชัน printIterable() รับข้อมูลชนิด iterable
สร้างออบเจ็กต์ MyIterator แล้วส่งเข้าไปยังฟังก์ชัน
ผลลัพธ์
abc
ข้อดีของการใช้ Iterables
รองรับการทำงานกับข้อมูลหลายประเภท เช่น Array และ Iterator
สามารถใช้ร่วมกับ foreach() ได้อย่างสะดวก
เพิ่มความยืดหยุ่นในการออกแบบฟังก์ชัน
เหมาะสำหรับการจัดการข้อมูลจำนวนมาก หรือข้อมูลที่ต้องการควบคุมลำดับการอ่าน
เปรียบเทียบ Array และ Iterator
Array	Iterator
ใช้งานง่าย	เหมาะกับข้อมูลที่ต้องควบคุมการวนลูป
ไม่ต้องสร้างคลาส	ต้อง implements Iterator
ใช้ foreach() ได้ทันที	ใช้ foreach() ได้หลังจาก implements Iterator
เหมาะกับข้อมูลทั่วไป	เหมาะกับข้อมูลที่มีโครงสร้างซับซ้อน
สรุป
Iterable คือชนิดข้อมูลที่สามารถวนลูปด้วยคำสั่ง foreach() ได้
ชนิดข้อมูล iterable ถูกเพิ่มเข้ามาใน PHP 7.1
สามารถใช้เป็นชนิดข้อมูลของ Function Parameters และ Return Types
ข้อมูลที่เป็น Iterable ได้แก่ Array และ Object ที่ implements Iterator Interface
คลาสที่ implements Iterator จะต้องสร้างเมธอด current(), key(), next(), rewind() และ valid() ให้ครบ
การใช้ Iterable ช่วยให้ฟังก์ชันสามารถรองรับข้อมูลได้หลายรูปแบบ ทำให้โค้ดมีความยืดหยุ่นและสามารถนำกลับมาใช้ซ้ำได้ง่ายขึ้น