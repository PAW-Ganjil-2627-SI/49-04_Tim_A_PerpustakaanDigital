
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu Anggota - Perpustakaan Digital</title>

    <style>
        :root {
            --moss: #365004;
            --apple: #8DA432;
            --flax: #EDE383;
            --gold: #925E06;
            --bistre: #351903;
            --bg: #F6F2D4;
            --card: #FDFBEF;
            --line: #DDD39A;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 15px;
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--bistre);
        }

        .kartu {
            width: 420px;
            max-width: 100%;
            margin: 25px auto;
            padding: 26px;
            background: var(--card);
            border: 2px solid var(--gold);
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(53, 25, 3, .15);
            overflow: hidden;
        }

        .judul {
            text-align: center;
            background: var(--moss);
            color: var(--flax);
            margin: -26px -26px 22px;
            padding: 22px 15px;
            border-bottom: 5px solid var(--apple);
        }

        .judul h2 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 23px;
            letter-spacing: 1px;
        }

        .judul p {
            margin: 7px 0 0;
            color: var(--flax);
            font-size: 13px;
            letter-spacing: 3px;
        }

        .detail {
            line-height: 1.5;
        }

        .detail p {
            margin: 0;
            padding: 11px 0;
            border-bottom: 1px solid var(--line);
            overflow-wrap: anywhere;
        }

        .detail strong {
            color: var(--gold);
            font-size: 13px;
        }

        .nomor {
            color: var(--moss);
            font-weight: 700;
            font-size: 16px;
        }

        .footer {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 2px solid var(--apple);
            text-align: center;
            color: var(--gold);
            font-size: 12px;
            font-style: italic;
        }

        .tombol {
            display: block;
            margin: 22px auto;
            padding: 12px 24px;
            background: var(--moss);
            color: var(--flax);
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .tombol:hover {
            background: #2A3F03;
        }

        @media print {
            @page {
                size: auto;
                margin: 10mm;
            }

            body {
                padding: 0;
                background: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .kartu {
                margin: 0 auto;
                box-shadow: none;
                break-inside: avoid;
            }

            .tombol {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="kartu">
    <div class="judul">
        <h2>PERPUSTAKAAN DIGITAL</h2>
        <p>KARTU ANGGOTA</p>
    </div>

    <div class="detail">
        <p>
            <strong>Nomor Kartu</strong><br>
            <span class="nomor">{{ $anggota->nomor_kartu }}</span>
        </p>

        <p>
            <strong>Nama Anggota</strong><br>
            {{ $anggota->nama }}
        </p>

        <p>
            <strong>Email</strong><br>
            {{ $anggota->email }}
        </p>

        <p>
            <strong>Jenis Keanggotaan</strong><br>
            {{ $anggota->tipeKeanggotaan->nama_tipe }}
        </p>

        <p>
            <strong>Berlaku Sampai</strong><br>
            {{ $anggota->tanggal_berakhir }}
        </p>
    </div>

    <div class="footer">
        Kartu Anggota Resmi Perpustakaan Digital
    </div>
</div>

<button class="tombol" onclick="window.print()">
    Cetak Kartu
</button>

</body>
</html>
