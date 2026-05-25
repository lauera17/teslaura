<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register PPDB</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background: linear-gradient(to right, #0f4c81, #3b82f6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container{
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-box{
            background-color: white;
            width: 400px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .register-box h1{
            text-align: center;
            color: #0f4c81;
            margin-bottom: 10px;
        }

        .register-box p{
            text-align: center;
            color: gray;
            margin-bottom: 30px;
        }

        .input-group{
            margin-bottom: 20px;
        }

        .input-group label{
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        .input-group input{
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus{
            border-color: #3b82f6;
            box-shadow: 0 0 5px rgba(59,130,246,0.5);
        }

        button{
            width: 100%;
            padding: 12px;
            border: none;
            background-color: #0f4c81;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            background-color: #2563eb;
        }

    </style>

</head>
<body>

    <div class="container">

        <div class="register-box">

            <h1>PPDB SEKOLAH</h1>
            <p>Form Registrasi Murid Baru</p>

              <form action="regist.php" method="POST">

                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="name" placeholder="Masukkan Username" required>
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan Email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan Password" required>
                </div>

                <button type="submit">Daftar Sekarang</button>

            </form>

        </div>

    </div>

</body>
</html>