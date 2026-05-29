<!DOCTYPE html>
<html>
<head>
    <title>Week 11 Activity: The Anti-Hacker Lab</title>

    <style>

        *{
            box-sizing:border-box;
        }

        body{
            margin:0;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:'Segoe UI', sans-serif;

            background:
            radial-gradient(circle at top,
            #1f2937 0%,
            #111827 45%,
            #030712 100%);
        }

        .card{
            width:100%;
            max-width:780px;
            background:#111827;
            border-radius:30px;
            padding:45px;
            text-align:center;
            position:relative;

            border:3px solid #38bdf8;

            box-shadow:
            0 0 25px rgba(56,189,248,0.35),
            0 0 60px rgba(14,165,233,0.2);
        }

        .robot{
            width:120px;
            height:120px;
            margin:0 auto 20px;
            border-radius:25px;
            background:#1e293b;
            border:4px solid #38bdf8;
            position:relative;

            box-shadow:
            0 0 25px rgba(56,189,248,0.4);
        }

        .robot::before{
            content:'';
            width:16px;
            height:16px;
            background:#38bdf8;
            border-radius:50%;
            position:absolute;
            top:-20px;
            left:50%;
            transform:translateX(-50%);
            box-shadow:0 0 15px #38bdf8;
        }

        .eye{
            width:18px;
            height:18px;
            background:#38bdf8;
            border-radius:50%;
            position:absolute;
            top:38px;

            box-shadow:0 0 15px #38bdf8;
        }

        .eye.left{
            left:28px;
        }

        .eye.right{
            right:28px;
        }

        .mouth{
            width:50px;
            height:8px;
            background:#38bdf8;
            position:absolute;
            bottom:28px;
            left:50%;
            transform:translateX(-50%);
            border-radius:20px;

            box-shadow:0 0 10px #38bdf8;
        }

        h1{
            margin:0;
            font-size:42px;
            color:#e2e8f0;
            font-weight:900;
            line-height:1.2;
        }

        .subtitle{
            margin-top:14px;
            color:#94a3b8;
            font-size:17px;
            margin-bottom:35px;
        }

        .panel{
            background:#0f172a;
            border-radius:24px;
            padding:28px;

            border:2px solid rgba(56,189,248,0.25);
        }

        form{
            display:flex;
            gap:12px;
        }

        input{
            flex:1;
            padding:16px;
            border-radius:16px;
            border:2px solid #334155;
            font-size:16px;
            outline:none;
            background:#020617;
            color:white;

            transition:0.3s;
        }

        input::placeholder{
            color:#64748b;
        }

        input:focus{
            border-color:#38bdf8;

            box-shadow:
            0 0 0 5px rgba(56,189,248,0.12);
        }

        button{
            padding:16px 26px;
            border:none;
            border-radius:16px;

            background:
            linear-gradient(135deg,#38bdf8,#0ea5e9);

            color:white;
            font-weight:800;
            cursor:pointer;
            font-size:15px;

            transition:0.3s;
        }

        button:hover{
            transform:translateY(-2px);

            box-shadow:
            0 10px 20px rgba(14,165,233,0.25);
        }

        .output{
            margin-top:25px;

            background:
            linear-gradient(135deg,#0f172a,#1e293b);

            color:white;
            padding:24px;
            border-radius:20px;
            text-align:left;

            border:2px solid rgba(56,189,248,0.2);
        }

        .output h3{
            margin-top:0;
            color:#38bdf8;
            font-size:20px;
        }

        code{
            color:#e2e8f0;
            word-break:break-all;
            font-size:15px;
        }

        .footer{
            margin-top:28px;
            display:flex;
            justify-content:center;
            gap:12px;
            flex-wrap:wrap;
        }

        .tag{
            background:#1e293b;
            color:#38bdf8;
            padding:10px 16px;
            border-radius:999px;
            font-size:13px;
            font-weight:700;

            border:1px solid rgba(56,189,248,0.2);
        }

    </style>
</head>

<body>

<div class="card">

    <div class="robot">

        <div class="eye left"></div>

        <div class="eye right"></div>

        <div class="mouth"></div>

    </div>

    <h1>
        Week 11 Activity:<br>
        The Anti-Hacker Lab
    </h1>

    <p class="subtitle">
        Advanced Web Development • CI4 Security Implementation
    </p>

    <div class="panel">

        <form method="post" action="<?= site_url('submit') ?>">

            <?= csrf_field() ?>

            <input
                type="text"
                name="user_input"
                placeholder="Try: <script>alert('Hacked')</script>"
            >

            <button type="submit">
                TEST
            </button>

        </form>

        <?php if (isset($user_input)): ?>

            <div class="output">

                <h3>Protected Output</h3>

                <code>
                    <?= esc($user_input) ?>
                </code>

            </div>

        <?php endif; ?>

    </div>

    <div class="footer">

        <div class="tag">CSRF Active</div>

        <div class="tag">XSS Escaping Enabled</div>

        <div class="tag">CodeIgniter 4</div>

    </div>

</div>

</body>
</html>