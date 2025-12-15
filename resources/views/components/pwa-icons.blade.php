<!-- ========================================= -->
<!-- PWA ICONS + INSTALL POPUP COMPONENT      -->
<!-- ========================================= -->

<!-- Floating icons -->
<div class="floating-icons">
    <!--<a href="https://web.facebook.com/profile.php?id=61572400757060" class="icon-btn" target="_blank" aria-label="Facebook">-->
    <!--    <img src="/public/icons/facebook.svg" alt="facebook">-->
    <!--</a>-->

    <!--<a href="https://wa.me/+2349038184535" class="icon-btn" target="_blank" aria-label="WhatsApp">-->
    <!--    <img src="/public/icons/whatsapp.svg" alt="whatsapp">-->
    <!--</a>-->

    <button id="installAppBtn" class="icon-btn install-btn wiggle-animate"
 title="Install App" style="display:none;">
        <img src="/public/icons/install.svg" alt="Install">
    </button>
</div>


<!-- iOS INSTALL POPUP -->
<div id="iosInstallTip" class="ios-install-tip-v2" style="display:none;">
    <div class="ios-tip-content">
        <div class="ios-tip-header">
            <img src="/assets/images/logo_mow.webp" width="40">
            <strong>Install App</strong>
        </div>

        <p>
            Tap the <img src="/public/icons/share-ios.svg" class="ios-share-icon" width="40"> 
            button, then select <b>“Add to Home Screen”</b>.
        </p>

        <button id="closeIosTip" class="ios-close-btn">Okay</button>
    </div>
</div>






<!-- ========================== -->
<!-- STYLES                     -->
<!-- ========================== -->
<style>
.floating-icons {
    position: fixed;
    right: 20px;
    top: 80%;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 99999;
}

.icon-btn {
    width: 50px;
    height: 50px;
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 6px 20px rgba(0,0,0,.15);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: none;
    padding: 0;
}

.icon-btn img {
    width: 34px;
    height: 34px;
}

.ios-install-tip {
    position: fixed;
    left: 20px;
    right: 20px;
    bottom: 24px;
    z-index: 99999;
}

.ios-inner {
    background: rgba(255,255,255,.97);
    padding: 12px 15px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    box-shadow: 0px 10px 30px rgba(0,0,0,.25);
}

.ios-text p {
    margin: 2px 0 0;
    font-size: 13px;
}

.close-ios {
    background: none;
    border: none;
    font-size: 20px;
    margin-left: auto;
    cursor: pointer;
}

/* iOS Install Tip V2 */
.ios-install-tip-v2 {
    position: fixed;
    left: 15px;
    right: 15px;
    bottom: 25px;
    z-index: 99999;
}

.ios-tip-content {
    background: rgba(255,255,255,0.98);
    border-radius: 18px;
    padding: 18px 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,.25);
    font-family: -apple-system, BlinkMacSystemFont, sans-serif;
    animation: slideUp 0.3s ease-out;
}

.ios-tip-header {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 17px;
    margin-bottom: 8px;
}

.ios-tip-content p {
    margin: 0 0 12px;
    font-size: 15px;
    line-height: 1.4;
}

.ios-share-icon {
    width: 18px;
    vertical-align: text-bottom;
}

.ios-close-btn {
    width: 100%;
    background: #059669; /* emerald */
    color: white;
    border: none;
    padding: 10px;
    border-radius: 12px;
    font-size: 15px;
    cursor: pointer;
}

/* Slide animation */
@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to   { transform: translateY(0);   opacity: 1; }
}

.icon-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(5, 150, 105, 0.4);
}

.wiggle-animate {
    animation: wiggle 1.4s ease-in-out infinite;
}

@keyframes wiggle {
    0%, 100% { transform: rotate(0deg); }
    20% { transform: rotate(7deg); }
    40% { transform: rotate(-7deg); }
    60% { transform: rotate(5deg); }
    80% { transform: rotate(-5deg); }
}



</style>


<!-- ========================== -->
<!-- JAVASCRIPT                -->
<!-- ========================== -->
<script>
// ------------------------------------------------------
// ANDROID – PWA INSTALL HANDLER
// ------------------------------------------------------
let deferredPrompt;
const installBtn = document.getElementById("installAppBtn");
const iosTip    = document.getElementById("iosInstallTip");
const isiOS = /iphone|ipad|ipod/i.test(navigator.userAgent.toLowerCase());
const isStandalone = window.navigator.standalone === true;

if (isiOS && !isStandalone) {
    // Show install button for iPhone ALWAYS
    installBtn.style.display = "flex";
}

window.addEventListener("beforeinstallprompt", (e) => {
    e.preventDefault();
    deferredPrompt = e;
    installBtn.style.display = "flex";
});

installBtn.addEventListener("click", async () => {
    const isiOS = /iphone|ipad|ipod/i.test(navigator.userAgent.toLowerCase());
    const isStandalone = window.navigator.standalone === true;

    // ---- iOS Flow ----
    if (isiOS && !isStandalone) {
        iosTip.style.display = "block";
        return;
    }

    // ---- Android Flow ----
    if (!deferredPrompt) return;
    deferredPrompt.prompt();
    await deferredPrompt.userChoice;
    deferredPrompt = null;
    installBtn.style.display = "none";
});

// Close iOS popup
document.getElementById("closeIosTip").onclick = () => {
    iosTip.style.display = "none";
};

// ------------------------------------------------------
// SERVICE WORKER
// ------------------------------------------------------
if ("serviceWorker" in navigator) {
    navigator.serviceWorker.register("/sw.js");
}

</script>

