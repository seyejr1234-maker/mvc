<div id="cookieBanner" class="cookie-banner">
    <div class="cookie-banner-icon">🍪</div>
    <h5 class="cookie-banner-title">Politique de cookies</h5>
    <p class="cookie-banner-subtitle">Quels cookies utilisons-nous et pourquoi ?</p>
    <p class="cookie-banner-text">
        Nous utilisons des cookies sur ce site. Certains sont nécessaires au bon fonctionnement
        du site (comme rester connecté), d'autres nous aident à comprendre comment il est utilisé
        afin de l'améliorer. Vous pouvez accepter tous les cookies ou les refuser.
    </p>
    <div class="cookie-banner-actions">
        <button id="cookieRefuse" type="button" class="btn btn-outline-secondary">Refuser</button>
        <button id="cookieAccept" type="button" class="btn btn-primary">Accepter tous les cookies</button>
    </div>
</div>

<style>
.page-content {
    transition: filter 0.4s ease;
}

.page-content.blurred {
    filter: blur(5px);
    pointer-events: none;
    user-select: none;
}

.cookie-banner {
    position: fixed;
    left: 50%;
    bottom: 24px;
    transform: translate(-50%, 30px);
    width: 92%;
    max-width: 480px;
    background: #fff;
    color: #212529;
    border-radius: 14px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
    padding: 1.5rem;
    z-index: 2000;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.35s ease, transform 0.35s ease;
}

.cookie-banner.show {
    opacity: 1;
    transform: translate(-50%, 0);
    pointer-events: auto;
}

.cookie-banner-icon {
    font-size: 1.8rem;
    margin-bottom: 0.25rem;
}

.cookie-banner-title {
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.cookie-banner-subtitle {
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.4rem;
}

.cookie-banner-text {
    font-size: 0.88rem;
    color: #495057;
    margin-bottom: 1.2rem;
}

.cookie-banner-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.6rem;
    flex-wrap: wrap;
}

@media (max-width: 480px) {
    .cookie-banner-actions {
        flex-direction: column-reverse;
    }
    .cookie-banner-actions .btn {
        width: 100%;
    }
}
</style>

<script>
(function () {
    var COOKIE_NAME = "cookie_consent";

    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? match[2] : null;
    }

    function setCookie(name, value, days) {
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + value + expires + "; path=/; SameSite=Lax";
    }

    var banner = document.getElementById("cookieBanner");
    var pageContent = document.getElementById("pageContent");
    var consent = getCookie(COOKIE_NAME);

    function openBanner() {
        pageContent.classList.add("blurred");
        banner.classList.add("show");
    }

    function closeBanner() {
        pageContent.classList.remove("blurred");
        banner.classList.remove("show");
    }

    if (!consent) {
        setTimeout(openBanner, 400);
    }

    document.getElementById("cookieAccept").addEventListener("click", function () {
        setCookie(COOKIE_NAME, "accepted", 365);
        closeBanner();
    });

    document.getElementById("cookieRefuse").addEventListener("click", function () {
        setCookie(COOKIE_NAME, "refused", 365);
        closeBanner();
    });
})();
</script>
