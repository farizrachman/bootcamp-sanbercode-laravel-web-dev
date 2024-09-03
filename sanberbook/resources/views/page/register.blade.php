<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign Up Form - SanberBook</title>
</head>

<body>
    <form action="/welcome" method="POST">
        @csrf
        <h1>Buat Account Baru</h1>
        <a href="/">Kembali ke home</a>
        <h3>Sign Up Form</h3>
        <label>First name:</label><br />
        <input type="text" name="firstname" id="firstname" /><br /><br />
        <label>Last name:</label><br />
        <input type="text" name="lastname" /><br /><br />
        <label>Gender:</label><br /><br />
        <input type="radio" value="male" name="gender" />Male<br />
        <input type="radio" value="femail" name="gender" />Female<br />
        <input type="radio" value="other" name="gender" /><del>Other</del><br /><br />
        <label>Nationality:</label><br /><br />
        <select name="nationality">
            <option value="Indonesian">Indonesian</option>
            <option value="Palestine">Palestine</option>
            <option value="Turki">Turki</option>
            <option value="Japan">Japan</option>
        </select>
        <br /><br />
        <label>Language Spoken:</label><br /><br />
        <input type="checkbox" name="language" value="Bahasa Indonesia" />Bahasa
        Indonesia<br />
        <input type="checkbox" name="language" value="English" />English<br />
        <input type="checkbox" name="language" value="Other" />Other<br /><br />
        <label>Bio:</label><br /><br />
        <textarea name="bio" rows="10" cols="30"></textarea><br />
        <input type="submit" name="submit" value="Sign Up">
    </form>
</body>

</html>