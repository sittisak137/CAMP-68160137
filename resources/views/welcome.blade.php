<!DOCTYPE HTML>
<html>
    <head>
        <title>Workshop #HTML - FORM</title>
        <link rel = "stylesheet" href="css/mycss.css"/>
    </head>
    <body>
    <h1>Workshop #HTML - FORM</h1>
    <form action="#" method="get" enctype="multipart/form-data">
        <table>
            <tr>
                <td><label for="fname">ชื่อ</label></td>
                <td><input type="text" id="fname" name="fname"></td>
            </tr>
            <tr>
                <td><label for="lname">สกุล</label></td>
                <td><input type="text" id="lname" name="lname"></td>
            </tr>
            <tr>
                <td><label for="birthday">วัน/เดือน/ปีเกิด</label></td>
                <td><input type="date" id="birthday" name="birthday"></td>
            </tr>
            <tr>
                <td><label for="age">อายุ</label></td>
                <td><input type="text" id="age" name="age"></td>
            </tr>
            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" id="male" name="gender" value="ชาย">
                    <label for="male">ชาย</label>
                    <input type="radio" id="female" name="gender" value="หญิง">
                    <label for="female">หญิง</label>
                </td>
            </tr>
            <tr>
                <td><label for="photo">รูป</label></td>
                <td><input type="file" id="photo" name="photo"></td>
            </tr>
            <tr>
                <td><label for="address">ที่อยู่</label></td>
                <td><textarea id="address" name="address" rows="8" cols="30"></textarea></td>
            </tr>
            <tr>
                <td><label for="color">สีที่ชอบ</label></td>
                <td>
                    <select id="color" name="color">
                        <option value="red">สีแดง</option>
                        <option value="green">สีเขียว</option>
                        <option value="blue">สีน้ำเงิน</option>
                        <option value="yellow">สีเหลือง</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" id="m1" name="music" value="เพื่อชีวิต">
                    <label for="m1">เพื่อชีวิต</label>
                    <input type="radio" id="m2" name="music" value="ลูกทุ่ง">
                    <label for="m2">ลูกทุ่ง</label>
                    <input type="radio" id="m3" name="music" value="อื่นๆ">
                    <label for="m3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <input type="checkbox" id="agree" name="agree" value="yes">
                    <label for="agree">ยินยอมให้เก็บข้อมูล</label>
                    <br><br>
                </td>
            </tr>
            <tr>
                <td><input type="reset" value="Reset"></td>
                <td><input type="submit" value="Submit"></td>
            </tr>
        </table>
    </form>
    </body>
</html>
