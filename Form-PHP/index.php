<!DOCTYPE html>
<html>
<head>
<title>Fire Alarm Certificate</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h3>ANNUAL MAINTENANCE CERTIFICATE: FIRE ALARM</h3>

<h1 class="red">HAWK EYE SECURITY DEVICES</h1>

<p class="borderline">Regd. Off.: L-152, Sector-12, Pratap Vihar, Ghaziabad-201001 (U.P.)</p>

<p>Website : www.hawkeyesecurity.co.in</p>

<p>E-mail : info@hawkeyesecurity.co.in , hawkeyesd@yahoo.com , ISO 9001:2008 Certified Co.</p>

<p>Ph. : 0120-4460212 , Mob. : 8285483304 , COMPLAINT NO.: 8287586535</p>

<hr class="line">

<form action="save.php" method="post">

<!-- FORM FIELDS -->

<div class="row">
<label>Name of Branch :</label>
<input type="text" name="branch">
</div>

<div class="row">
<label>Name of Branch Manager :</label>
<input type="text" name="manager">
</div>

<div class="row">
<label>Landline Phone Number :</label>
<input type="text" name="phone">
</div>

<div class="row">
<label>Date :</label>
<input type="text" name="date">
</div>

<p class="certify">
This is to certify that fire Alarm system installed at the branch has been inspescted by me.The following eqipments/items installed in the branch have serviced and found to be in working condition/ out of order
</p>


<!-- FIRST TABLE -->

<table class="table1">

<tr>
<th class="sno">S.No</th>
<th>Equipment Details</th>
<th>Nos</th>
<th>Make & Model & Serial No</th>
<th>function Report</th>
</tr>

<tr>
<td>1</td>
<td>Control Panel</td>
<td><input type="text" name="cam_status"></td>
<td><input type="text" name="cam_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>

<tr>
<td>2</td>
<td>Detcotor</td>
<td><input type="text" name="dvr_status"></td>
<td><input type="text" name="dvr_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>

<tr>
<td>3</td>
<td>Smoke dectors</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>


<tr>
<td>4</td>
<td>Heat dectors</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>


<tr>
<td>5</td>
<td>Flame dectors</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>


<tr>
<td>6</td>
<td>Bateert Backup plane</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>


<tr>
<td>7</td>
<td>NO battery Dies</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>


<tr>
<td>8</td>
<td>Power Supply</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>


<tr>
<td>9</td>
<td>Power Supply</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>


<tr>
<td>10</td>
<td>Power Supply</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>


<tr>
<td>11</td>
<td>Power Supply</td>
<td><input type="text" name="power_status"></td>
<td><input type="text" name="power_remark"></td>
<td><input type="text" name="cam_remark"></td>
</tr>

</table>


<p class="certify">
The CCTV system has been inspected and all devices are functioning properly.
</p>


<!-- SECOND TABLE -->

<table class="table1">

<tr>
<th class="sno">S.No</th>
<th>Name</th>
<th>Designation</th>
<th>Signature</th>
</tr>

<tr>
<td>1</td>
<td><input type="text" name="name1"></td>
<td><input type="text" name="desig1"></td>
<td><input type="text" name="sign1"></td>
</tr>

<tr>
<td>2</td>
<td><input type="text" name="name2"></td>
<td><input type="text" name="desig2"></td>
<td><input type="text" name="sign2"></td>
</tr>

</table>



<p class="line-field">Signature : <input type="text" name="signature"></p>

<p class="line-field">Name of Technician : <input type="text" name="tech_name"></p>

<p class="line-field">Mobile No : <input type="text" name="mobile"></p>

<p class="line-field">Date : <input type="text" name="date2"></p>

<h4 class="bm">BM Certificate</h4>

<p class="bmtext">
This is to certify that Mr.
<input type="text" name="mr_name">
of M/s.
<input type="text" name="company">
has serviced the branch Fire Alarm System in our presence.
The system installed in the branch is found to be in working condition / out of order.
</p>
<div class="bmrow">

<div>
<p>Date : <input type="text" name="bm_date"></p>

<p>Place : <input type="text" name="place"></p>

<p>Stamp of Branch : <input type="text" name="stamp"></p>
</div>

<div>
<p>Signature of BM : <input type="text" name="bm_sign"></p>

<p>Name of BM : <input type="text" name="bm_name"></p>

<p>Mob No : <input type="text" name="bm_mobile"></p>

<p>SS No : <input type="text" name="ss_no"></p>
</div>

</div>

<br><br>

<button type="submit">Submit</button>

</form>

</div>



</body>
</html>