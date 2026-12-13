<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Data</title>
</head>
<body>

    <h1>Patient Data</h1>

    <?php
    if (isset($_POST['parse'])) {//يجعل ملف php يقرأ ملف xml عند الضغط على الزر 
        $filter = $_POST['filter'];

        // 1. إنشاء كائن DOMDocument وتحميل ملف XML
        $xmlDoc = new DOMDocument();
        $xmlDoc->load("Patients.xml");//(هان إسم ملف xml)

        // 2. بناء رأس الجدول المطابق لـ Table 1 و Figure 2 (باستخدام colspan="3")
        echo "<table border='1'>";
        echo "<tr>
                <th colspan='3'>Personal Data</th>
                <th colspan='3'>Encounters</th>
              </tr>";
        echo "<tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Encounter Date</th>
                <th>Doctor ID</th>
                <th>Fee</th>
              </tr>";

        // 3. جلب جميع عناصر المرضى <Patients>
        $patients = $xmlDoc->getElementsByTagName("Patients");

        foreach ($patients as $patient) {
            // استخراج قيمة السمة ID
            $id = $patient->getAttribute("ID");

            // استخراج البيانات الشخصية (الاسم الأول والأخير)
            $firstName = $patient->getElementsByTagName("FirstName")->item(0)->nodeValue;
            $lastName  = $patient->getElementsByTagName("LastName")->item(0)->nodeValue;

            // جلب جميع المراجعات <Encounters> الخاصة بالمريض الحالي فقط
            $encounters = $patient->getElementsByTagName("Encounters");

            foreach ($encounters as $encounter) {
                $date     = $encounter->getElementsByTagName("EncounterDate")->item(0)->nodeValue;
                $doctorId = $encounter->getElementsByTagName("DoctorID")->item(0)->nodeValue;
                $fee      = $encounter->getElementsByTagName("Fee")->item(0)->nodeValue;

                // 4. تطبيق شرط التصفية حسب اختيار المستخدم من القائمة المنسدلة
                if ($filter == "all" || ($filter == "gt200" && floatval($fee) >= 200)) {
                    echo "<tr>";
                    echo "<td>$id</td>";
                    echo "<td>$firstName</td>";
                    echo "<td>$lastName</td>";
                    echo "<td>$date</td>";
                    echo "<td>$doctorId</td>";
                    echo "<td>$fee</td>";
                    echo "</tr>";
                }
            }
        }
        echo "</table><br>";
    }
    ?>

    <!-- نموذج الإدخال (Form) المطابق لـ Figure 2 -->
    <form method="POST" action="">
        <select name="filter">
            <option value="all" <?php if(isset($_POST['filter']) && $_POST['filter'] == 'all') echo 'selected'; ?>>All Encounters</option>
            <option value="gt200" <?php if(isset($_POST['filter']) && $_POST['filter'] == 'gt200') echo 'selected'; ?>>Fee Greater Than 200</option>
        </select>
        <br><br>
        <button type="submit" name="parse">Click Me To Parse XML File</button>
    </form>

</body>
</html>