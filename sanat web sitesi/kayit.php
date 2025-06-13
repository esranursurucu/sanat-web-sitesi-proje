<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt OL</title>
</head>
<style>

</style>
<body>
<div class="register-container">
        <div class="register-box">
            <h2>Kayıt Ol</h2>
            <form action="kayit_ol.php" method="POST">
                <label for="ad">Ad:</label>
                <input type="text" id="ad" name="ad" required>
                
                <label for="soyad">Soyad:</label>
                <input type="text" id="soyad" name="soyad" required>
                
                <label for="tc">T.C. Kimlik Numarası:</label>
                <input type="text" id="tc" name="tc" maxlength="11" required>
                
                <label>Cinsiyet:</label>
                <div class="gender">
                    <input type="radio" id="male" name="gender" value="male" required>
                    <label for="male">Erkek</label>
                    
                    <input type="radio" id="female" name="gender" value="female" required>
                    <label for="female">Kadın</label>
                </div>
                
                <label for="birthdate">Doğum Tarihi:</label>
                <input type="date" id="birthdate" name="birthdate" required>
                
                <label for="phone">Telefon Numarası:</label>
                <input type="tel" id="phone" name="phone" pattern="[0-9]{10}"  required>
                
                <label for="email">E-posta Adresi:</label>
                <input type="email" id="email" name="email" required>
                
                <label for="password">Parola Oluştur:</label>
                <input type="password" id="password" name="password" required>
                
                <button type="submit">Kayıt Ol</button>
            </form>
        </div>
    </div>
</body>
</html>