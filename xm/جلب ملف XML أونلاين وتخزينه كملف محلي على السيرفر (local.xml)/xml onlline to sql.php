<?php
// 1. الاتصال بقاعدة البيانات MySQL
$conn = new mysqli("localhost", "root", "", "database_name");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. الرابط الأونلاين لملف الـ XML
$onlineUrl = "https://www.w3schools.com/xml/cd_catalog.xml";

// 3. تحميل ملف الـ XML الأونلاين مباشرة في الذاكرة
$xmlDoc = new DOMDocument();
$xmlDoc->load($onlineUrl);

// 4. جلب العناصر وتخزينها في جدول قاعدة البيانات
$items = $xmlDoc->getElementsByTagName("CD");

foreach ($items as $item) {
    $title   = $conn->real_escape_string($item->getElementsByTagName("TITLE")->item(0)->nodeValue);
    $artist  = $conn->real_escape_string($item->getElementsByTagName("ARTIST")->item(0)->nodeValue);
    $country = $conn->real_escape_string($item->getElementsByTagName("COUNTRY")->item(0)->nodeValue);

    $sql = "INSERT INTO table_name (title, artist, country) 
            VALUES ('$title', '$artist', '$country')";

    $conn->query($sql);
}

echo "Online XML data stored into SQL database successfully!";
$conn->close();
?>