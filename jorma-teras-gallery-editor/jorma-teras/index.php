<?php require "common.php"; $notice=$_SESSION["notice"]??""; unset($_SESSION["notice"]); ?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Saunaremontit, terassit ja kattoremontit Tikkakoskella ja lähialueilla.">
    <title>Saunaremontti Tikkakoski | Rakennus Jorma Teräs Oy</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>

    <header>
        <div class="topbar">
            <span>Tikkakoski ja lähialueet</span>
            <a href="tel:+358401234567">040 123 4567</a>
        </div>

        <div class="navbar">
            <a href="index.php" class="logo">
                <img src="images/jt-logo.png" alt="Rakennus Jorma Teräs Oy">
            </a>

            <nav>
                <a href="#etusivu">Etusivu</a>
                <a href="#palvelut">Palvelut</a>
                <a href="#galleria">Galleria</a>
                <a href="#yritys">Yritys</a>
                <a href="#yhteystiedot">Yhteystiedot</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" id="etusivu">
            <div class="hero-content">
                <span class="subtitle">Rakennus Jorma Teräs Oy</span>

                <h1>
                    Rakennamme.<br>
                    Remontoimme.<br>
                    <span>Uudistamme.</span>
                </h1>

                <p>Luotettavaa rakentamista ja remontointia Tikkakoskella vuodesta 1987.</p>

                <a class="button" href="#yhteystiedot">Pyydä tarjous →</a>
            </div>

            <div class="hero-image">
                <img src="images/hero.jpg" alt="Rakennusyrityksen toteuttama remonttikohde">
            </div>
        </section>

        <div class="company-info">
            <div>
                <strong>1987</strong>
                <span>Rakennusalalla vuodesta</span>
            </div>

            <div>
                <strong>5</strong>
                <span>Tiimin jäsentä</span>
            </div>

            <div>
                <strong>Tikkakoski</strong>
                <span>Paikallinen palvelu</span>
            </div>
        </div>

        <section id="palvelut">
            <div class="section-heading">
                <span class="subtitle">01 / Palvelut</span>
                <h2>Mitä me teemme?</h2>
            </div>

            <div class="services">
                <article>
                    <span class="number">01</span>
                    <h3>Saunaremontit</h3>
                    <p>Saunojen uudistaminen asiakkaan toiveiden mukaan.</p>
                </article>

                <article>
                    <span class="number">02</span>
                    <h3>Terassit</h3>
                    <p>Terassien suunnittelu ja rakentaminen.</p>
                </article>

                <article>
                    <span class="number">03</span>
                    <h3>Kattoremontit</h3>
                    <p>Kattojen remontointi ja korjaustyöt.</p>
                </article>

                <article>
                    <span class="number">04</span>
                    <h3>Muut remontit</h3>
                    <p>Pienemmät omakotitalojen remontit.</p>
                </article>
            </div>
        </section>

        <section id="galleria">
            <div class="section-heading">
                <span class="subtitle">02 / Referenssit</span>
                <h2>Työmme jälki.</h2>
                <p>Tutustu aikaisempiin remonttikohteisiimme.</p>
            </div>

            <div class="gallery">
                <img src="images/project1.jpg?v=<?=hash_file('sha256', __DIR__.'/images/project1.jpg')?>" alt="Remonttikohde 1" loading="lazy">
                <img src="images/project2.jpg?v=<?=hash_file('sha256', __DIR__.'/images/project2.jpg')?>" alt="Remonttikohde 2" loading="lazy">
                <img src="images/project3.jpg?v=<?=hash_file('sha256', __DIR__.'/images/project3.jpg')?>" alt="Remonttikohde 3" loading="lazy">
</div>
        </section>

        <section id="yritys">
            <div class="about-content">
                <span class="subtitle">03 / Yritys</span>
                <h2>Paikallista osaamista.</h2>

                <p>Jorma Teräs on työskennellyt rakennusalalla vuodesta 1987.</p>

                <p>Olemme pieni viiden hengen rakennusalan tiimi. Palvelemme asiakkaita Tikkakoskella ja lähikunnissa.</p>

                <p>Laatu ja asiakastyytyväisyys ovat meille tärkeitä.</p>
            </div>

            <div class="team">
                <h3>Tiimimme</h3>

                <div class="team-member">
                    <strong>Jorma Teräs</strong>
                    <span>Yrittäjä</span>
                </div>

                <div class="team-member">
                    <strong>Rakennustiimi</strong>
                    <span>4 työntekijää</span>
                </div>
            </div>
        </section>

        <section id="kotitalousvahennys">
            <div>
                <span class="subtitle">Hyvä tietää</span>
                <h2>Kotitalousvähennys</h2>

                <p>Remonttitöistä voi saada kotitalousvähennystä, jos vähennyksen ehdot täyttyvät.</p>
            </div>

            <a class="button"
               href="https://www.vero.fi/"
               target="_blank"
               rel="noopener noreferrer">
                Lue lisää →
            </a>
        </section>

        <section id="yhteystiedot">
            <div class="contact-info">
                <span class="subtitle">04 / Yhteystiedot</span>
                <h2>Suunnitellaan yhdessä.</h2>

                <p>Onko sinulla remontti mielessä? Ota yhteyttä!</p>

                <a class="contact-phone" href="tel:+358401234567">
                    040 123 4567
                </a>

                <a href="mailto:jorma@jormateras.fi">
                    jorma@jormateras.fi
                </a>

                <p>Tikkakoski, Suomi</p><p>Tarjouspyynnön tietoja ja kuvia käytetään remonttitarjouksen käsittelyyn.</p>
            </div>

            <div class="contact-form">
                <h3>Pyydä tarjous</h3>

                <?php if ($notice === "success"): ?>
                    <p class="success-message">Kiitos! Tarjouspyyntösi on lähetetty onnistuneesti.</p>
                <?php endif; ?>
                <?php if ($notice === "error"): ?>
                    <p class="error-message">Tarjouspyynnön lähettäminen epäonnistui. Tarkista tiedot ja yritä uudelleen.</p>
                <?php endif; ?>
                <form action="submit_request.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><div hidden><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>

                    <label for="name">Nimi</label>
                    <input type="text" id="name" name="name" maxlength="100" required>

                    <label for="email">Sähköposti</label>
                    <input type="email" id="email" name="email" maxlength="255" required>

                    <label for="phone">Puhelinnumero</label>
                    <input type="tel" id="phone" name="phone" maxlength="30">

                    <label for="message">Kerro remontistasi</label>
                    <textarea id="message" name="message" rows="5" maxlength="10000" required></textarea>

                    <label for="photos">Lisää kuvia kohteesta</label>
                    <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
                    <small>Enintään 5 kuvaa, 5 Mt / kuva.</small>
                    <div id="image-preview" aria-live="polite"></div>

                    <button class="button" type="submit">
                        Lähetä tarjouspyyntö
                    </button>

                    

                </form>
            </div>
        </section>
    </main>

    <footer>
        <p>Rakennus Jorma Teräs Oy</p>
        <p>&copy; <?php echo date("Y"); ?></p>
        <a href="#etusivu">Takaisin ylös ↑</a>
    </footer>

    <dialog id="lightbox" aria-label="Kuvan esikatselu">
        <button id="close-lightbox" type="button" aria-label="Sulje">×</button>
        <img id="lightbox-image" alt="">
    </dialog>
    <script src="script.js?v=1"></script>
</body>
</html>
