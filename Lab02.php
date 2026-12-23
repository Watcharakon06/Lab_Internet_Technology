<?php
// 1. ใช้ if / elseif / else เช็กช่วงอายุ
$age = 20;

if ($age < 13) {
    echo "วัยเด็ก";
} elseif ($age <= 19) {
    echo "วัยรุ่น";
} elseif ($age <= 59) {
    echo "วัยผู้ใหญ่";
} else {
    echo "วัยผู้สูงอายุ";
}

echo "<br>"; // ขึ้นบรรทัดใหม่ (ถ้าเปิดในเบราว์เซอร์) หรือใช้ "\n" ถ้ารันผ่าน CLI

// 2. ใช้ switch เช็กความชอบเกม (ส่วนตัวชอบ Pubg ที่สุด)
$favoriteGame = "Pubg";

switch ($favoriteGame) {
    case "Pubg":
    echo "Pubg";
        echo "สุดยอด! นี่คือเกมโปรดเลย โดดร่มยิงเดือดๆ เล่นกี่รอบก็ไม่เบื่อ";
        break;
    case "Valorant":
    echo "Valorant";
        echo "เกม FPS ยิงคมๆ สกิลเท่ดี แต่ใจยังเทให้ Pubg มากกว่า";
        break;
    case "HON":
    echo "HON";
        echo "MOBA ในตำนาน จังหวะบวกดุเดือดมาก แต่ส่วนตัวชอบแนว Pubg มากกว่า";
        break;
    case "DOTA":
    echo "DOTA";
        echo "MOBA ระดับตำนาน ใช้กลยุทธ์และทีมเวิร์กสูงมาก แต่ยังชอบ Pubg ที่สุด";
        break;
    case "FiveM":
    echo "FiveM";
        echo "สายโรลเพลย์สังคมคึกคักดีครับ แต่ถ้าให้เลือกเล่นจริงๆ ขอเลือก Pubg";
        break;
    default:
        echo "เป็นเกมที่น่าสนใจนะ แต่ส่วนตัวชอบเล่น Pubg มากที่สุดครับ";
}
?>