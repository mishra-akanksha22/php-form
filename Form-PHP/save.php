<?php

$branch = $_POST['branch'];
$manager = $_POST['manager'];
$phone = $_POST['phone'];
$date = $_POST['date'];

$name1 = $_POST['name1'];
$desig1 = $_POST['desig1'];
$sign1 = $_POST['sign1'];

$name2 = $_POST['name2'];
$desig2 = $_POST['desig2'];
$sign2 = $_POST['sign2'];

$signature = $_POST['signature'];
$tech_name = $_POST['tech_name'];
$mobile = $_POST['mobile'];
$date2 = $_POST['date2'];

$mr_name = $_POST['mr_name'];
$company = $_POST['company'];

$bm_date = $_POST['bm_date'];
$place = $_POST['place'];
$stamp = $_POST['stamp'];

$bm_sign = $_POST['bm_sign'];
$bm_name = $_POST['bm_name'];
$bm_mobile = $_POST['bm_mobile'];
$ss_no = $_POST['ss_no'];

echo "<h2>Form Data</h2>";

echo "Branch Name : ".$branch."<br>";
echo "Branch Manager : ".$manager."<br>";
echo "Phone : ".$phone."<br>";
echo "Date : ".$date."<br><br>";

echo "Engineer 1 : ".$name1." - ".$desig1." - ".$sign1."<br>";
echo "Engineer 2 : ".$name2." - ".$desig2." - ".$sign2."<br><br>";

echo "Signature : ".$signature."<br>";
echo "Technician Name : ".$tech_name."<br>";
echo "Mobile : ".$mobile."<br>";
echo "Date : ".$date2."<br><br>";

echo "Mr Name : ".$mr_name."<br>";
echo "Company : ".$company."<br><br>";

echo "BM Date : ".$bm_date."<br>";
echo "Place : ".$place."<br>";
echo "Stamp : ".$stamp."<br>";

echo "BM Signature : ".$bm_sign."<br>";
echo "BM Name : ".$bm_name."<br>";
echo "BM Mobile : ".$bm_mobile."<br>";
echo "SS No : ".$ss_no."<br>";

?>
?>