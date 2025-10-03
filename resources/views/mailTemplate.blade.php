<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Akun - PMB STIS</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #bfdbfe 0%, #e5e7eb 100%);
            color: #374151;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #fff;
            text-align: center;
            padding: 40px 20px;
            position: relative;
        }

        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
        }

        .header h1 {
            margin-bottom: 10px;
            font-size: 28px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .content {
            padding: 30px 20px;
        }

        .greeting {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .greeting .username {
            color: #2563eb;
        }

        .description {
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.6;
            color: #4b5563;
        }

        .verification {
            background: linear-gradient(120deg, #2563eb 0%, #1d4ed8 80%);
            border: 2px solid #1d4ed8;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            margin-bottom: 25px;
        }

        .verification h3 {
            font-size: 20px;
            font-weight: bold;
            color: white;
            margin-bottom: 10px;
        }

        .verification p {
            font-size: 14px;
            color: white;
            margin-bottom: 15px;
        }

        .verify-button {
            display: inline-block;
            background: white;
            color: black;
            font-weight: 600;
            font-size: large;
            padding: 12px 25px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .verify-button:hover {
            transform: translateY(-2px);
        }

        .data-section {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
        }

        .data-section h2 {
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table td {
            padding: 10px 15px;
        }

        .data-table td:first-child {
            font-weight: 600;
            width: 30%;
            background: #f3f4f6;
            border-radius: 8px 0 0 8px;
        }

        .data-table td:nth-child(2) {
            width: 5%;
            text-align: center;
        }

        .data-table td:last-child {
            font-weight: 500;
            color: #2563eb;
            border-radius: 0 8px 8px 0;
        }

        .footer {
            background: #f3f4f6;
            padding: 25px 20px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        .footer p {
            margin: 3px 0;
        }

        @media screen and (max-width: 640px) {
            .header h1 {
                font-size: 24px;
            }

            .greeting {
                font-size: 18px;
            }

            .verify-button {
                padding: 10px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="40" height="40">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h1>Verifikasi Akun</h1>
            <p>PMB Polstat STIS - Platform Pencarian Kost</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p class="greeting">Halo <span class="username">{{ $details['nama'] }}</span>! 👋</p>
            <p class="description">Terima kasih telah mendaftar di platform PMB STIS. Untuk melengkapi proses registrasi Anda,
                silakan verifikasi akun anda menggunakan token berikut</p>

            <!-- Verification -->
            <div class="verification">
                <h3>Verifikasi Akun Anda</h3>
                <p>Segera Aktifkan akun anda menggunakan Token berikut:</p>
                <b class="verify-button">{{ $details['token'] }}</b>
            </div>

            <!-- User Data -->
            <div class="data-section">
                <h2>Detail Registrasi Anda</h2>
                <table class="data-table">
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td>{{ $details['nama'] }}</td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>:</td>
                        <td>{{ $details['email'] }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal Register</td>
                        <td>:</td>
                        <td>{{ $details['datetime'] }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>PMB Polstat STIS</strong></p>
            <p>Platform Terpercaya untuk Pencarian Kost di Sekitar Kampus</p>
            <p>Jika Anda mengalami kesulitan, silakan hubungi tim support kami.</p>
            <p class="italic">Versi 1.0.3 Limited Beta</p>
        </div>
    </div>
</body>

</html>
