<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>RCA Player Registration Form</title>
<link rel="stylesheet" href="form1.css">
</head>

<body>

<div class="form-container">

    <div class="header">
        <div class="logo">
            <img src="rca-logo.png" alt="RCA Logo">
        </div>
        <h1>Rajasthan Cricket Association</h1>
        <p>SMS Stadium, North Pavilion, Ambedkar Circle, Jaipur 302005 Rajasthan INDIA</p>
        <p> Phone: +91-141-5117001/3 &nbsp;  Fax: +91-141-5117002 &nbsp;  www.cricketrajasthan.in &nbsp;  E-mail: rca@cricketrajasthan.in</p>
    </div>

<hr>

<div class="title">Player Registration Form</div>

<div style="display:flex; justify-content:space-between; margin:10px 0;">
    <label>Date: <input type="date"></label>
    <label style="margin-right:5%;">Form No: <input type="text"></label>
</div>

<table class="tb1">
<tr>
    <td colspan="2">Registration No.</td>
    <td colspan="6"><input type="text" class="full"></td>
</tr>
<tr>
    <td colspan="8" class="blue">For RCA Office use only</td>
</tr>
</table>

<br>

<table class="tb2">
<tr>
    <td>First Name</td>
    <td><input type="text" class="full"></td>
</tr>
<tr>
    <td>Sur Name</td>
    <td><input type="text" class="full"></td>
</tr>
</table>

<br>

<table class="tb3">
<tr>
    <td>Date of Birth<br>(dd/mm/yyyy)</td>
    <td colspan="6"><input type="date" class="full"></td>
    <td class="blue center"> Attach Certificate<input type="file"></td>
</tr>

<tr>
    <td colspan="2">Place of Birth Village/City & Tehsil</td>
    <td colspan="8"><input type="text" class="full"></td>
</tr>

<tr>
    <td colspan="2">Place of Birth District</td>
    <td colspan="8"><input type="text" class="full"></td>
</tr>

<tr>
    <td colspan="2">Place of Birth State</td>
    <td colspan="8"><input type="text" class="full"></td>
</tr>

<tr>
    <td colspan="2">Certificate Details</td>
    <td><input type="text" class="full"></td>
    <td colspan="8" class="blue">
        <input type="text" placeholder="Date of Issue / Issuing Agency" class="full">
    </td>
</tr>
</table>

<br>

<table class="tb4">
<tr>
    <td colspan="2">Father’s Name</td>
    <td><input type="text" class="full"></td>
    <td colspan="2" rowspan="4" class="blue">
        Attach employment certificate.<br>
        If self employed / unemployed,<br>
        attach affidavit.<input type="file">
    </td>
</tr>

<tr>
    <td colspan="2">DOB</td>
    <td><input type="date" class="full"></td>
</tr>

<tr>
    <td colspan="2">Place of Birth</td>
    <td><input type="text" class="full"></td>
</tr>

<tr>
    <td colspan="2">Occupation</td>
    <td><input type="text" class="full"></td>
</tr>

<tr>
    <td colspan="2">Certificate Details</td>
    <td><input type="text" class="full"></td>
    <td colspan="2" class="blue">
        <input type="text" placeholder="Date of Issue / Issuing Agency" class="full">
    </td>
</tr>
</table>

<br>

<b>Residential & Communication Details</b>

<table class="tb5">
<tr>
    <td colspan="2">Residential<br>Address</td>
    <td colspan="6"><textarea class="full"></textarea></td>
</tr>

<tr>
    <td colspan="2">City</td>
    <td colspan="2"><input type="text" class="full"></td>
    <td colspan="2">Pin Code</td>
    <td colspan="2"><input type="text" class="full"></td>
</tr>

<tr>
    <td colspan="2">District</td>
    <td colspan="2"><input type="text" class="full"></td>
    <td colspan="2">State</td>
    <td colspan="2"><input type="text" class="full"></td>
</tr>

<tr>
    <td colspan="2">Phone</td>
    <td colspan="2"><input type="text" class="full"></td>
    <td colspan="2">Mobile</td>
    <td colspan="2"><input type="text" class="full"></td>
</tr>

<tr>
    <td colspan="2">E-mail</td>
    <td colspan="6"><input type="email" class="full"></td>
</tr>
</table>

<div class="footer-note">
    (Attach certificate given by approved authorities**)
</div>

</div>

</body>
</html>
