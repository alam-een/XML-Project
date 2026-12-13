<?php
// 1. الاتصال بقاعدة البيانات (food_menu)
$conn = new mysqli("localhost", "root", "", "Company");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. تحميل ملف الـ XML باستخدام DOMDocument
$xmlDoc = new DOMDocument();
$xmlDoc->load("");

// 3. جلب جميع عناصر <food> من ملف الـ XML
$foods = $xmlDoc->getElementsByTagName("food");

// 4. المرور على كل عنصر وإدخاله إلى جدول foods في قاعدة البيانات
foreach ($foods as $food) {
    // استخراج القيم من وسوم الـ XML
    $name        = $food->getElementsByTagName("name")->item(0)->nodeValue;
    $price       = $food->getElementsByTagName("price")->item(0)->nodeValue;
    $description = $food->getElementsByTagName("description")->item(0)->nodeValue;
    $calories    = $food->getElementsByTagName("calories")->item(0)->nodeValue;

    // تنظيف النصوص لتجنب أخطاء علامات التنصيص (مثل ' ) في جملة SQL
    $name        = $conn->real_escape_string($name);
    $description = $conn->real_escape_string($description);

    // 5. كتابة وتنفيذ استعلام الإدخال (INSERT)
    $sql = "INSERT INTO foods (Name, price, description, calories) 
            VALUES ('$name', '$price', '$description', '$calories')";

    if ($conn->query($sql) === TRUE) {
        echo "Inserted: $name <br>";
    } else {
        echo "Error: " . $conn->error . "<br>";
    }
}

// 6. إغلاق الاتصال بقاعدة البيانات
$conn->close();
?>