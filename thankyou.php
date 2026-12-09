<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coderead</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="new/logo.png">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #292463;
            padding: 40px 15px;
        }

        .thankyou-wrapper {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            border-radius: 8px;
            padding: 40px 30px;
            text-align: center;
        }

        .check-icon {
            width: 60px;
            height: 60px;
            /*background: #292463;*/
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }

        h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .sub-text {
            color: #000;
            font-size: 18px;
            font-weight: 600;
            /* margin-bottom: 30px; */
                width: 80%;
    margin: 0px auto 30px;
        }

        .video-box {
            width: 100%;
            margin-bottom: 25px;
        }

        .video-box iframe {
            width: 100%;
            height: 450px;
            border-radius: 6px;
        }

        .join-text {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .arrow {
            font-size: 22px;
            margin-bottom: 15px;
        }

        .whatsapp-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #292463;
            color: #fff;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .whatsapp-btn img {
            width: 22px;
        }

        .description {
            font-size: 15px;
            color: #333;
            max-width: 600px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }

        footer {
            font-size: 13px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 28px;
            }

            .video-box iframe {
                height: 250px;
            } .sub-text{
                width: 100%;
            }
        }



        .popup {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.65);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.popup-content {
    background: #fff;
    padding: 30px;
    max-width: 400px;
    width: 90%;
    border-radius: 10px;
    text-align: center;
}

.popup-content h2 {
    margin-bottom: 10px;
}

.popup-content p {
    margin-bottom: 20px;
}

.popup-content a {
    background: #25D366;
    color: #fff;
    padding: 12px 26px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
}

.close-btn {
    margin-top: 15px;
    display: inline-block;
    cursor: pointer;
    color: #555;
        padding-left: 30px;
}
.check-icon img{
    height:50px;
}

.whatsapp-btn.disabled {
    opacity: 0.5;
    pointer-events: none;
    cursor: not-allowed;
}
    </style>
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5G8HCBXX');</script>
<!-- End Google Tag Manager -->
</head>
<body>
    
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5G8HCBXX"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    <div class="thankyou-wrapper">

        <div class="check-icon"><img src="new/logo.png"></div>

        <h1>Thank You for Taking the First Step!</h1>

        <p class="sub-text">
           👉  You have made a great decision to upskill in software development.
Before you go, watch the video below to understand how this training will help you build real projects and prepare for software jobs.
        </p>

        <!-- YouTube Video -->
        <div class="video-box">
          <div id="player"></div>
        </div>

        <p class="join-text">If you have any doubts about the course, career path, or learning roadmap — message us directly. Our team is here to help you</p>
      

        <div class="arrow">↓</div>

        <!-- WhatsApp Button -->
       <a href="https://wa.me/message/CHYQJ7DL7O6VL1"
   target="_blank"
   class="whatsapp-btn disabled"
   id="whatsappBtn"
   onclick="return false;">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg">
    Message Our Training Team
</a>

        <p class="sub-text">
            
        </p>

        <footer>
            Copyright © 2025 All rights reserved.
        </footer>

    </div>


   

<!-- Popup -->
<div class="popup" id="whatsappPopup">
    <div class="popup-content">
        <h2>🚀  Join Our WhatsApp Community</h2>
        <p>Career guidance, updates & support</p>

        <a href="https://wa.me/message/CHYQJ7DL7O6VL1" target="_blank">
            Join WhatsApp Group
        </a>

        <div class="close-btn" onclick="closePopup()">Close</div>
    </div>
</div>

<!-- YouTube API -->
<script src="https://www.youtube.com/iframe_api"></script>
<script>
let player;
let maxWatchedTime = 0;
let actionDone = false;

function onYouTubeIframeAPIReady() {
    player = new YT.Player('player', {
        videoId: 'Zmd_Vdlwu_M',
        playerVars: {
            autoplay: 1,
            mute: 1,
            controls: 1,
            modestbranding: 1,
            rel: 0
        },
        events: {
            onReady: startTracking
        }
    });
}

function startTracking() {
    setInterval(() => {
        if (!player || typeof player.getCurrentTime !== 'function') return;
        if (player.getPlayerState() !== YT.PlayerState.PLAYING) return;

        const currentTime = player.getCurrentTime();

        /* 🔒 Prevent forward seek */
        if (currentTime > maxWatchedTime + 1.2) {
            player.seekTo(maxWatchedTime, true);
            return;
        }

        maxWatchedTime = Math.max(maxWatchedTime, currentTime);

        /* ✅ AFTER 6 MINUTES */
        if (!actionDone && maxWatchedTime >= 360) {
            actionDone = true;

            // Enable WhatsApp button
            const btn = document.getElementById('whatsappBtn');
            btn.classList.remove('disabled');
            btn.onclick = null;

            // Show popup
            document.getElementById('whatsappPopup').style.display = 'flex';

            console.log('✅ 6 minutes reached');
        }

    }, 500);
}

function closePopup() {
    document.getElementById('whatsappPopup').style.display = 'none';
}
</script>


</body>
</html>
