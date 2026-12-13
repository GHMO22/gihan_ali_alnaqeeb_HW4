<?php
include "database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $std_name = $_POST["std_name"];
    $std_statuss  = $_POST["std_status"];
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $image_name  = time() . "_" . basename($_FILES["std_image"]["name"]);
    $target_file = $upload_dir . $image_name;

    if ($std_name != "" && move_uploaded_file($_FILES["std_image"]["tmp_name"], $target_file)) {
        $insertSql = "INSERT INTO student (std_name, std_status, std_image) VALUES ('$std_name', $std_statuss, '$target_file')";
        if ($conn->query($insertSql)) {
            header("Location: index3.php"); // لمنع تكرار الإضافة عند تحديث الصفحة
            exit;
        }
    }
}
$sql = "SELECT std_ID, std_name, std_status, std_image FROM student ORDER BY std_ID ASC";
$result = $conn->query($sql);
$students = $result->fetch_all(MYSQLI_ASSOC);

$count = count($students);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> student database </title>
    <style>
        
        body {
            font-family: Tahoma, Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 40px 20px;
            direction: rtl;
            color: #1e293b;
        }

        /* نموذج الإضافة */
        .add-box {
            background: white;
            width: 100%;
            max-width: 500px;
            margin: 0 auto 50px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
            border-top: 5px solid #2563eb;
        }

        .add-box h2 {
            text-align: center;
            margin: 0 0 30px;
            color: #1e3a8a;
            font-size: 25px;
        }

        .add-box label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #334155;
        }

        .add-box input,
        .add-box select {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #dbe3ef;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 15px;
            transition: 0.3s;
        }

        .add-box input:focus,
        .add-box select:focus {
            outline: none;
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .add-box button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 17px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .add-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(37, 99, 235, 0.25);
        }

        /* بطاقات الطلاب */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: auto;
        }

        .student-card {
            background: white;
            padding: 28px 20px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(15, 23, 42, 0.06);
            border: 1px solid #e8edf5;
            transition: 0.3s;
        }

        .student-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        }

        .student-card img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 18px;
            border: 4px solid #eff6ff;
            margin-bottom: 15px;
        }

        .student-card h3 {
            color: #1e3a8a;
            margin: 10px 0;
            font-size: 20px;
        }

        .pass,
        .fail {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 14px;
        }

        .pass {
            background: #dcfce7;
            color: #166534;
        }

        .fail {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty-msg {
            text-align: center;
            color: #64748b;
            font-size: 18px;
            padding: 30px;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .add-box {
                padding: 25px 18px;
            }
        }

    </style>
</head>
<body>
    <!-- الادخال-->
    <div class="add-box">
        <h2>إضافة طالب جديد</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <label>صورة الطالب:</label>
            <input type="file" name="std_image" accept="image/*" required>

            <label>اسم الطالب:</label>
            <input type="text" name="std_name" placeholder="أدخل اسم الطالب" required>

            <label>حالة الطالب:</label>
            <select name="std_status">
                <option value="1">ناجح</option>
                <option value="0">راسب</option>
            </select>

            <button type="submit">إضافة</button>
        </form>
    </div>
    <!-- العرض-->
    <div class="cards-container">
        <?php
        if ($count > 0) {
            for ($i = 0; $i < $count; $i++) {
                $name  = $students[$i]["std_name"];
                $image = "http://localhost/HW4/" . $students[$i]["std_image"];

                if ($students[$i]["std_status"] == 1) {
                    $statusText = '<span class="pass">ناجح</span>';
                } else {
                    $statusText = '<span class="fail">راسب</span>';
                }
        ?>
                <div class="student-card">
                    <img src="<?php echo $image; ?>" alt="صورة الطالب">
                    <h3><?php echo $name; ?></h3>
                    <div><?php echo $statusText; ?></div>
                </div>
        <?php
            }
        } else {
        ?>
            <p class="empty-msg">لا توجد سجلات في الجدول حالياً</p>
        <?php } ?>
    </div>

</body>
</html>