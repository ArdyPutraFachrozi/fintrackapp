<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fintrack - Home</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
        }

        body{
            font-family:'Poppins',system-ui,sans-serif;
            min-height:100vh;
            background:linear-gradient(135deg,#020617,#0f172a);
            display:flex;
        }

        .hero{
            position:relative;
            flex:1;
            background:linear-gradient(135deg,#0ea5e9,#2563eb);
            overflow:hidden;
        }

        /* decorative circles */
        .hero::before{
            content:"";
            position:absolute;
            width:520px;
            height:520px;
            background:rgba(255,255,255,0.08);
            border-radius:50%;
            top:-180px;
            right:-180px;
        }

        .hero::after{
            content:"";
            position:absolute;
            width:420px;
            height:420px;
            background:rgba(0,0,0,0.12);
            border-radius:50%;
            bottom:-160px;
            left:-160px;
        }

        .content{
            position:relative;
            z-index:1;
            height:100%;
            display:flex;
            flex-direction:column;
            justify-content:center;
            padding:0 10%;
            color:#fff;
            max-width:1200px;
        }

        .brand{
            font-size:4rem;
            font-weight:800;
            letter-spacing:0.15em;
        }

        .tagline{
            margin-top:1.2rem;
            max-width:520px;
            font-size:1.05rem;
            line-height:1.7;
            color:rgba(255,255,255,0.92);
        }

        .buttons{
            margin-top:2.5rem;
            display:flex;
            gap:1.2rem;
            flex-wrap:wrap;
        }

        .btn{
            min-width:200px;
            padding:0.9rem 2.2rem;
            border-radius:999px;
            font-weight:600;
            font-size:1rem;
            text-decoration:none;
            text-align:center;
            transition:all 0.3s ease;
            box-shadow:0 14px 35px rgba(0,0,0,0.35);
        }

        .btn-primary{
            background:#ffffff;
            color:#2563eb;
        }

        .btn-primary:hover{
            transform:translateY(-3px);
            box-shadow:0 20px 45px rgba(0,0,0,0.45);
        }

        .btn-secondary{
            background:rgba(255,255,255,0.18);
            color:#ffffff;
            backdrop-filter:blur(8px);
            border:1px solid rgba(255,255,255,0.25);
        }

        .btn-secondary:hover{
            background:rgba(255,255,255,0.28);
        }

        @media(max-width:768px){
            .content{
                padding:0 8%;
            }
            .brand{
                font-size:2.6rem;
                letter-spacing:0.12em;
            }
            .tagline{
                font-size:0.95rem;
            }
        }
    </style>
</head>
<body>

<section class="hero">
    <div class="content">
        <div class="brand">FINTRACK</div>

        <div class="tagline">
            Kelola dan catat keuangan Anda dengan lebih rapi, aman,
            dan efisien. Cocok untuk kebutuhan personal maupun UMKM.
        </div>

        <div class="buttons">
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
        </div>
    </div>
</section>

</body>
</html>
