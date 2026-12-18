<link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo base_url(); ?>assets/css/icons.min.css" rel="stylesheet" />
<script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/sweetalert.js"></script>

<style>
    /* @import url('https://fonts.googleapis.com/css?family=Raleway:400,700'); */
    @import url('<?php echo base_url(); ?>assets/css/style.css');

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
    }

    html,
    body {
        height: 100%;
        overflow: hidden;
        /* Prevents scrolling */
    }

    body {
        background-image: linear-gradient(135deg, rgba(22, 35, 67, .58), rgba(37, 63, 105, .24)), url('<?= base_url('assets/images/bg.jpeg'); ?>');
        background-size: cover;
        background-position: center;
        transition: background-image .5s ease;
    }

    ::-webkit-scrollbar {
        width: 0px;
        background: transparent;
    }

    .container {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;

    }

    .screen {
        /* background: linear-gradient(90deg, #5D54A4, #7C78B8); */
        position: relative;
        height: 300px;
        width: 360px;
        box-shadow: 0px 0px 24px #5C5696;
        /* background-color: rgba(255, 255, 255, 0.6); */
        background-color: transparent;

    }

    .screen__content {
        z-index: 1;
        position: relative;
        height: 100%;

    }

    .screen__background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 0;
        -webkit-clip-path: inset(0 0 0 0);
        clip-path: inset(0 0 0 0);
        background-color: transparent;
    }


    .screen__background__shape {
        transform: rotate(45deg);
        position: absolute;
    }

    .screen__background__shape1 {
        height: 520px;
        width: 520px;
        background: #FFF;
        top: -50px;
        right: 120px;
        border-radius: 0 72px 0 0;
        background-color: rgba(255, 255, 255, 0.6);
    }

    .screen__background__shape2 {
        height: 220px;
        width: 220px;
        background: #6C63AC;
        top: -172px;
        right: 0;
        border-radius: 32px;
        background-color: rgba(93, 84, 164, 0.6);
    }

    .screen__background__shape3 {
        height: 540px;
        width: 190px;
        /* background: linear-gradient(270deg, #5D54A4, #6A679E); */
        top: -24px;
        right: 0;
        border-radius: 32px;
        background-color: rgba(93, 84, 164, 0.6);
    }

    .screen__background__shape4 {
        height: 400px;
        width: 200px;
        background: #7E7BB9;
        top: 420px;
        right: 50px;
        border-radius: 60px;
    }

    .login {
        width: 320px;
        padding: 30px;
        padding-top: 56px;
    }

    #loginButton {
        justify-content: center;
    }

    .login__field {
        padding: 10px 0px;
        position: relative;
        /* margin-left: 30px; */

    }

    .login__icon {
        position: absolute;
        top: 30px;
        color: #7875B5;

    }

    .login__input {
        border: none;
        border-bottom: 2px solid #D1D1D4;
        background: none;
        padding: 10px;
        padding-left: 24px;
        font-weight: 700;
        width: 100%;
        transition: .2s;
        align-items: center;
        border-radius: 5px;
        margin-left: 7%;
    }

    .login__input:active,
    .login__input:focus,
    .login__input:hover {
        outline: none;
        border-bottom-color: #6A679E;
    }

    .login__submit {
        background: #fff;
        font-size: 14px;
        margin-top: 30px;
        padding: 16px 20px;
        border-radius: 26px;
        border: 1px solid #D4D3E8;
        text-transform: uppercase;
        font-weight: 700;
        display: flex;
        align-items: center;
        width: 100%;
        color: #4C489D;
        box-shadow: 0px 2px 2px #5C5696;
        cursor: pointer;
        transition: .2s;
        margin-left: 20px;
    }

    .login__submit:active,
    .login__submit:focus,
    .login__submit:hover {
        border-color: #6A679E;
        outline: none;
    }

    .button__icon {
        font-size: 24px;
        margin-left: auto;
        color: #7875B5;
    }

    .social-login {
        position: absolute;
        height: 140px;
        width: 160px;
        text-align: center;
        bottom: 0px;
        right: 0px;
        color: #fff;
    }

    .social-icons {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .social-login__icon {
        padding: 20px 10px;
        color: #fff;
        text-decoration: none;
        text-shadow: 0px 0px 8px #7875B5;
    }

    .social-login__icon:hover {
        transform: scale(1.5);
    }

    .custom-alert {
        position: absolute;
        top: 0;
        right: 0;
        margin: 1rem;
        z-index: 1050;
    }

    .login-container {
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .glass-card {
        width: 400px;
        padding: 35px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.82);
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
        text-align: center;
        transform: scale(0.8);
        transform-origin: center;
    }

    .login-title {
        color: #25365f;
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 25px;
    }

    /* INPUT BOX */
    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 2px solid transparent;
        transition: 0.3s;
    }

    .form-control:focus {
        border: 2px solid var(--bs-primary);
        var(--bs-primary);
        box-shadow: 0 0 12px rgba(5, 93, 226, 0.6);
    }

    .form-label {
        color: black;
        font-weight: 500;
    }

    .btn-login {
        height: 48px;
        border-radius: 10px;
        background-color: var(--bs-primary);

        border: none;
        font-size: 18px;
        font-weight: 600;
        color: white;
        transition: 0.3s ease;
    }

    .btn-login:hover {
        background-color: var(--bs-primary);
        box-shadow: 0 0 12px rgba(5, 93, 226, 0.6);
        color: white;
    }

    .small-links a {
        color: black;
        font-size: 14px;
        text-decoration: none;
        transition: 0.3s;
    }

    .small-links a:hover {
        color: var(--bs-primary);
    }

    .small-links {
        margin-top: 15px;
        display: flex;
        justify-content: space-between;
    }

    .footer-text {
        color: white;
        font-size: 13px;
        margin-top: 30px;
        text-align: center;
    }

    #snow {
        position: fixed;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
        z-index: 9999;
        display: none;
    }

    .snowflake {
        position: absolute;
        top: -50px;
        color: rgba(0, 140, 255, 0.8);
        font-size: 20px;
        user-select: none;
        animation: fall linear infinite;
        filter: drop-shadow(0 0 2px rgba(0, 100, 255, 0.4));
    }

    body.seasonal-halloween .snowflake {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(224, 218, 205, .9) 0%, rgba(128, 119, 108, .65) 55%, rgba(70, 66, 61, 0) 100%);
        color: transparent;
        filter: blur(.5px) drop-shadow(0 0 3px rgba(153, 145, 133, .35));
        animation-name: ghostFall;
    }

    body.seasonal-christmas .snowflake {
        color: rgba(255, 255, 255, .95);
        filter: drop-shadow(0 0 5px rgba(132, 216, 255, .9));
    }

    body.seasonal-newyear .snowflake {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 207, 145, .95) 0%, rgba(239, 126, 43, .8) 52%, rgba(122, 54, 22, 0) 100%);
        color: transparent;
        filter: blur(.5px) drop-shadow(0 0 4px rgba(242, 133, 52, .65));
        animation-name: ghostFall;
    }

    @keyframes ghostFall {
        0% {
            transform: translateY(-50px) translateX(0) rotate(-8deg);
        }

        25% {
            transform: translateY(25vh) translateX(25px) rotate(8deg);
        }

        50% {
            transform: translateY(50vh) translateX(-20px) rotate(-8deg);
        }

        75% {
            transform: translateY(75vh) translateX(20px) rotate(8deg);
        }

        100% {
            transform: translateY(110vh) translateX(-10px) rotate(-8deg);
        }
    }

    @keyframes fall {
        0% {
            transform: translateY(-50px) translateX(0) rotate(0deg);
        }

        25% {
            transform: translateY(25vh) translateX(30px) rotate(90deg);
        }

        50% {
            transform: translateY(50vh) translateX(-30px) rotate(180deg);
        }

        75% {
            transform: translateY(75vh) translateX(30px) rotate(270deg);
        }

        100% {
            transform: translateY(110vh) translateX(-20px) rotate(360deg);
        }
    }

    #cursor-dust {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 10000;
        display: none;
    }

    .cursor-particle {
        position: fixed;
        pointer-events: none;
        font-size: 10px;
        color: #ffffff;
        text-shadow:
            0 0 5px #00aaff,
            0 0 10px #008cff;
        animation: christmasDust 0.8s ease-out forwards;
    }

    #cursor-trail {
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100vh;
        pointer-events: none;
        z-index: 9998;
        display: none;
    }

    .seasonal-login-banner {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10001;
        padding: 10px 18px;
        border: 1px solid rgba(255, 255, 255, .35);
        border-radius: 999px;
        color: #fff;
        background: rgba(22, 35, 67, .76);
        box-shadow: 0 8px 28px rgba(0, 0, 0, .25);
        backdrop-filter: blur(10px);
        text-align: center;
        font-size: 13px;
        white-space: nowrap;
    }

    .seasonal-login-banner[hidden] {
        display: none !important;
    }

    body.seasonal-christmas {
        background-image: linear-gradient(135deg, rgba(13, 53, 42, .28), rgba(12, 36, 60, .2)), url('<?= base_url('assets/images/christmas.jpg'); ?>');
    }

    body.seasonal-halloween {
        background-image: linear-gradient(135deg, rgba(27, 10, 48, .78), rgba(83, 34, 90, .35)), url('<?= base_url('assets/images/halloween.jpeg'); ?>');
    }

    body.seasonal-newyear {
        background-image: linear-gradient(135deg, rgba(16, 25, 57, .58), rgba(112, 66, 112, .28)), url('<?= base_url('assets/images/christmas.jpg'); ?>');
    }

    body.seasonal-halloween .glass-card {
        box-shadow: 0 0 34px rgba(169, 89, 225, .48);
    }

    body.seasonal-christmas .glass-card {
        box-shadow: 0 0 34px rgba(104, 220, 175, .42);
    }

    body.seasonal-newyear .glass-card {
        box-shadow: 0 0 34px rgba(255, 203, 103, .48);
    }

    body.seasonal-halloween .btn-login {
        background-color: #704095;
    }

    body.seasonal-christmas .btn-login {
        background-color: #247354;
    }

    body.seasonal-newyear .btn-login {
        background-color: #574574;
    }

    @media (max-width: 480px) {
        .seasonal-login-banner {
            top: 12px;
            max-width: calc(100vw - 24px);
            white-space: normal;
        }

        .glass-card {
            width: min(400px, calc(100vw - 30px));
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .snowflake,
        .cursor-particle {
            animation-duration: 2s !important;
        }
    }

    @keyframes christmasDust {
        0% {
            opacity: 1;
            transform: translate(0, 0) scale(1);
        }

        100% {
            opacity: 0;
            transform: translate(var(--move-x),
                    var(--move-y)) scale(0);
        }
    }
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MONITORING</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/loan.png'); ?>">
</head>

<div id="seasonal-login-banner" class="seasonal-login-banner" role="status" aria-live="polite" hidden>
    <span id="seasonal-login-banner-text"></span>
</div>
<canvas id="cursor-trail" aria-hidden="true"></canvas>

<div class="container">
    <div id="snow"></div>
    <div id="cursor-dust"></div>
    <div class="login-container">
        <div class="glass-card">

            <img src="<?= base_url(); ?>assets/images/loan.png" style="width: 160px; margin-bottom: 15px;" />

            <div class="mb-3 text-start">
                <label class="form-label text-black">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Enter username">
            </div>

            <div class="mb-3 text-start">
                <label class="form-label text-black">Password</label>

                <div class="position-relative">
                    <input type="password" id="password" name="password" class="form-control pe-5"
                        placeholder="Enter password">

                    <button type="button" onclick="togglePassword(event)"
                        class="btn position-absolute top-50 end-0 translate-middle-y me-3 border-0 bg-transparent p-0">

                        <i class="mdi mdi-eye-outline fs-5"></i>
                    </button>
                </div>
            </div>

            <button class="btn btn-login w-100" id="submit">Login</button>

            <!-- <div class="small-links">
                <a href="#">Forgot Password?</a>
                <a href="#">Create Account</a>
            </div> -->
        </div>
        <div class="footer-text">
            ©
            <script>document.write(new Date().getFullYear())</script> LOAN MONITORING-SYS.
        </div>
    </div>
</div>

<script>
    $(function () {
        $("#submit").on('click', function () {

            let username = $("#username").val();
            let password = $("#password").val();

            // ✅ Show loading swal
            Swal.fire({
                title: '<strong>Authenticating...</strong>',
                html: '<i class="fa fa-spinner fa-spin" style="font-size: 24px; color: #4caf50;"></i><br><br>Please wait while we verify your credentials.',
                showConfirmButton: false,
                background: 'linear-gradient(135deg, #f3f4f6, #e0f7fa)',
                color: '#333',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    const swalContent = Swal.getHtmlContainer();
                    if (swalContent) {
                        swalContent.style.textAlign = 'center';
                    }
                }
            });

            $.ajax({
                type: "POST",
                url: "<?= site_url('Login_cont/authenticate'); ?>",
                data: { username: username, password: password },
                dataType: "json",
                success: function (response) {
                    console.log(response);

                    // -------------------------ibalik ra og mo bayad na--------------------
                    if (response.success) {
                        Swal.close();
                        window.location.href = response.redirect;
                    } else {
                        Swal.fire("Error", response.message, "error");
                    }
                    // -------------------------ibalik ra og mo bayad na--------------------

                    // if (response.success) {
                    //     Swal.close(); // close loading
                    //     window.location.href = response.redirect;
                    // } else {
                    //     Swal.close();
                    //     window.location.href = response.redirect;
                    // }
                },
                error: function () {
                    Swal.fire("Error", "Server error occurred.", "error");
                }
            });
        });


        $(document).on("keydown", function (e) {
            if (e.key === "Enter") {
                $("#submit").click();
            }
        });
    });

    function togglePassword(event) {
        const button = event.currentTarget;
        const input = button.parentElement.querySelector("input");
        const icon = button.querySelector("i");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("mdi-eye-outline", "mdi-eye-off-outline");
        } else {
            input.type = "password";
            icon.classList.replace("mdi-eye-off-outline", "mdi-eye-outline");
        }
    }

    const snow = document.getElementById('snow');
    const cursorDust = document.getElementById('cursor-dust');
    const trailCanvas = document.getElementById('cursor-trail');
    const trailContext = trailCanvas.getContext('2d');
    const seasonalBanner = document.getElementById('seasonal-login-banner');
    const seasonalBannerText = document.getElementById('seasonal-login-banner-text');
    const trailPoints = [];
    let currentSeasonalMode = 'none';
    let effectsEnabled = false;
    let trailFrame = null;

    function getSeasonalPreviewMode() {
        const preview = new URLSearchParams(window.location.search).get('seasonal_preview');
        return ['halloween', 'christmas', 'newyear'].includes(preview) ? preview : null;
    }

    function getSeasonalDate(now) {
        const preview = getSeasonalPreviewMode();
        if (preview === 'halloween') return new Date(now.getFullYear(), 9, 17);
        if (preview === 'christmas') return new Date(now.getFullYear(), 11, 1);
        if (preview === 'newyear') return new Date(now.getFullYear(), 11, 26);
        return now;
    }

    function getSeasonalMode(date) {
        const month = date.getMonth();
        const day = date.getDate();
        if (month === 9 && day >= 17) return 'halloween';
        if (month === 11 && day <= 25) return 'christmas';
        if ((month === 11 && day >= 26) || (month === 0 && day === 1)) return 'newyear';
        return 'none';
    }

    function resizeTrailCanvas() {
        trailCanvas.width = window.innerWidth * window.devicePixelRatio;
        trailCanvas.height = window.innerHeight * window.devicePixelRatio;
        trailContext.setTransform(window.devicePixelRatio, 0, 0, window.devicePixelRatio, 0, 0);
    }

    function setLoginEffects(enabled) {
        effectsEnabled = enabled;
        snow.style.display = enabled ? 'block' : 'none';
        cursorDust.style.display = enabled ? 'block' : 'none';
        trailCanvas.style.display = enabled ? 'block' : 'none';
        document.querySelectorAll('.btn-login').forEach(function (button) {
            button.classList.toggle('seasonal-button', enabled);
        });

        if (enabled && trailFrame === null) {
            trailFrame = requestAnimationFrame(drawSeasonalTrail);
        } else if (!enabled && trailFrame !== null) {
            cancelAnimationFrame(trailFrame);
            trailFrame = null;
            trailContext.clearRect(0, 0, trailCanvas.width, trailCanvas.height);
            trailPoints.length = 0;
        }
    }

    function refreshLoginSeason() {
        const now = new Date();
        const date = getSeasonalDate(now);
        currentSeasonalMode = getSeasonalMode(date);
        document.body.classList.remove('seasonal-halloween', 'seasonal-christmas', 'seasonal-newyear');

        const symbols = currentSeasonalMode === 'halloween'
            ? ['👻', '🦇', '🕸️']
            : currentSeasonalMode === 'newyear'
                ? ['🎉', '🎊', '✨']
                : ['❄', '❅', '✦'];

        if (currentSeasonalMode !== 'none') {
            document.body.classList.add('seasonal-' + currentSeasonalMode);
            snow.style.display = 'block';
            document.querySelectorAll('#snow .snowflake').forEach(function (flake, index) {
                flake.textContent = currentSeasonalMode === 'halloween' || currentSeasonalMode === 'newyear'
                    ? '' : symbols[index % symbols.length];
            });

            const target = currentSeasonalMode === 'halloween'
                ? new Date(date.getFullYear(), 10, 1)
                : currentSeasonalMode === 'christmas'
                    ? new Date(date.getFullYear(), 11, 25)
                    : new Date(date.getFullYear() + (date.getMonth() === 11 ? 1 : 0), 0, 1);
            const today = new Date(date.getFullYear(), date.getMonth(), date.getDate());
            const days = Math.max(0, Math.ceil((target - today) / 86400000));
            const eventName = currentSeasonalMode === 'halloween' ? 'Spooky season'
                : currentSeasonalMode === 'christmas' ? 'Christmas season' : 'New Year';
            const countdown = currentSeasonalMode === 'halloween'
                ? days + ' days until November 1'
                : currentSeasonalMode === 'christmas'
                    ? days === 0 ? 'Merry Christmas!' : days + ' days until Christmas'
                    : days === 0 ? 'Happy New Year!' : days + ' days until New Year';
            const previewText = getSeasonalPreviewMode() ? ' · PREVIEW' : '';
            seasonalBannerText.textContent = symbols[0] + '  ' + eventName + ' · ' + date.toLocaleDateString(undefined, {
                month: 'long', day: 'numeric', year: 'numeric'
            }) + ' · ' + countdown + previewText;
            seasonalBanner.hidden = false;
            setLoginEffects(true);
        } else {
            seasonalBanner.hidden = true;
            setLoginEffects(false);
        }

        const nextMidnight = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 0, 1);
        setTimeout(refreshLoginSeason, nextMidnight.getTime() - now.getTime());
    }

    function createCursorParticle(x, y) {
        if (!effectsEnabled) return;
        const particle = document.createElement('span');
        particle.className = 'cursor-particle';
        const particles = currentSeasonalMode === 'halloween'
            ? ['👻', '🦇', '🕸️']
            : currentSeasonalMode === 'newyear'
                ? ['✨', '🎉', '⭐']
                : ['❄', '✦', '✧', '•', '❅'];
        particle.textContent = particles[Math.floor(Math.random() * particles.length)];
        particle.style.color = currentSeasonalMode === 'halloween' ? '#efd9ff'
            : currentSeasonalMode === 'newyear' ? '#ffe6a3' : '#dff7ff';
        particle.style.textShadow = currentSeasonalMode === 'halloween'
            ? '0 0 8px #a454e8, 0 0 16px #ff9142'
            : currentSeasonalMode === 'newyear' ? '0 0 8px #f6b84a, 0 0 16px #e98eb5'
                : '0 0 7px #6ec6ff, 0 0 14px #4fa8ff';
        particle.style.left = (x + Math.random() * 20 - 10) + 'px';
        particle.style.top = (y + Math.random() * 20 - 10) + 'px';
        particle.style.setProperty('--move-x', (Math.random() * 60 - 30) + 'px');
        particle.style.setProperty('--move-y', (Math.random() * -60 - 10) + 'px');
        particle.style.fontSize = (Math.random() * 9 + 10) + 'px';
        cursorDust.appendChild(particle);
        setTimeout(() => particle.remove(), 1500);
    }

    function drawSeasonalTrail() {
        if (!effectsEnabled) {
            trailFrame = null;
            return;
        }
        trailContext.clearRect(0, 0, window.innerWidth, window.innerHeight);
        for (let i = trailPoints.length - 1; i >= 0; i--) {
            trailPoints[i].life -= 0.045;
            if (trailPoints[i].life <= 0) trailPoints.splice(i, 1);
        }
        if (trailPoints.length > 1) {
            const colors = currentSeasonalMode === 'halloween'
                ? ['rgba(173, 91, 228, 0)', '#d5a4ff', '#ff9b42']
                : currentSeasonalMode === 'newyear'
                    ? ['rgba(255, 230, 163, 0)', '#ffe6a3', '#e98eb5']
                    : ['rgba(214, 243, 255, 0)', '#c8efff', '#96daff'];
            const gradient = trailContext.createLinearGradient(
                trailPoints[0].x, trailPoints[0].y,
                trailPoints[trailPoints.length - 1].x, trailPoints[trailPoints.length - 1].y
            );
            gradient.addColorStop(0, colors[0]);
            gradient.addColorStop(.55, colors[1]);
            gradient.addColorStop(1, colors[2]);
            trailContext.beginPath();
            trailContext.moveTo(trailPoints[0].x, trailPoints[0].y);
            trailPoints.forEach(point => trailContext.lineTo(point.x, point.y));
            trailContext.strokeStyle = gradient;
            trailContext.lineWidth = 5;
            trailContext.lineCap = 'round';
            trailContext.shadowBlur = 18;
            trailContext.shadowColor = colors[2];
            trailContext.stroke();
            trailContext.shadowBlur = 0;
        }
        trailFrame = requestAnimationFrame(drawSeasonalTrail);
    }

    document.addEventListener('mousemove', function (event) {
        if (!effectsEnabled) return;
        createCursorParticle(event.clientX, event.clientY);
        trailPoints.push({ x: event.clientX, y: event.clientY, life: 1 });
        if (trailPoints.length > 28) trailPoints.shift();
    });

    window.addEventListener('resize', resizeTrailCanvas);
    resizeTrailCanvas();

    const seasonalFlakes = ['\u2744', '\u2745', '\u2726'];
    for (let i = 0; i < 60; i++) {
        const flake = document.createElement('span');
        flake.className = 'snowflake';
        flake.textContent = seasonalFlakes[Math.floor(Math.random() * seasonalFlakes.length)];
        flake.style.left = Math.random() * 100 + 'vw';
        flake.style.fontSize = (Math.random() * 15 + 10) + 'px';
        const duration = Math.random() * 8 + 6;
        flake.style.animationDuration = duration + 's';
        flake.style.animationDelay = -(Math.random() * duration) + 's';
        flake.style.opacity = Math.random() * .5 + .4;
        snow.appendChild(flake);
    }

    document.addEventListener('DOMContentLoaded', refreshLoginSeason);
</script>