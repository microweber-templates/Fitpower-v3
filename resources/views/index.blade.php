@extends('templates.base::layouts.master')

@section('head')
<style>
    body.Fitpower .navigation-holder,
    body.Fitpower #footer-layout,
    body.Fitpower .mw-powered-by { display: none !important; }
    .gym { color: #222; background: #fff; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .gym h1, .gym h2, .gym h3, .gym p, .gym a, .gym li, .gym button { font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .gym a { text-decoration: none; }
    .gym-header { background: #000; position: relative; z-index: 5; }
    .gym-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 40px; min-height: 83px; position: relative; }
    .gym-wordmark { color: #fff; font-weight: 800; letter-spacing: 0.02em; font-size: 42px; line-height: 1; white-space: nowrap; }
    .gym-nav { display: flex; gap: 4px; list-style: none; margin: 0; padding: 0; align-items: center; }
    .gym-nav a { color: #fff; font-size: 16px; letter-spacing: 0.04em; padding: 8px 12px; }
    .gym-burger { display: none; width: 25px; height: 25px; padding: 0; border: 0; background: transparent; cursor: pointer; flex-direction: column; justify-content: center; gap: 5px; }
    .gym-burger span { display: block; width: 25px; height: 2px; background: #fff; }
    .gym-btn { display: inline-block; background: #e00086; color: #fff; padding: 10px 16px; font-size: 13px; font-weight: 700; letter-spacing: 0.04em; border: 0; }
    .gym-btn:hover { background: #b8006c; color: #fff; }
    .gym-btn-line { background: #fff; color: #e00086; border: 1px solid #e00086; }
    .gym-hero { height: 1000px; min-height: 1000px; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; background: #000 center / cover no-repeat; position: relative; overflow: hidden; }
    .gym-hero video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; }
    .gym-hero::before { content: ""; position: absolute; inset: 0; background: rgba(147, 0, 135, 0.19); z-index: 1; }
    .gym-hero-copy { position: relative; z-index: 2; width: 100%; max-width: 100%; min-width: 0; box-sizing: border-box; padding: 80px 16px; }
    .gym-hero h1 { color: #fff; font-size: clamp(36px, 11vw, 92px); line-height: 1.05; margin: 0 0 18px; font-weight: 800; letter-spacing: 0; }
    .gym-hero p { margin: 0; font-size: 20px; color: #fff; }
    .gym-about { background: #f4f4f4; text-align: center; padding: 72px 20px; }
    .gym-about h2, .gym-tour h2, .gym-find h2 { font-size: 52px; margin: 0 0 12px; letter-spacing: 0.04em; color: #000; }
    .gym-cards h2 { font-size: 62px; margin: 0 0 12px; letter-spacing: 0.04em; color: #000; }
    .gym-about p { max-width: 760px; margin: 0 auto 18px; color: #444; line-height: 1.6; }
    .gym-feature { background: #140816 center / cover no-repeat; min-height: 420px; display: flex; align-items: center; justify-content: center; }
    .gym-feature img { width: min(760px, 88%); height: 340px; object-fit: cover; display: block; }
    .gym-cards { padding: 28px 20px 10px; }
    .gym-cards .gym-lead { text-align: center; color: #666; font-size: 20px; }
    .gym-cards .gym-lead a { color: #e00086; }
    .gym-pass { max-width: 1100px; margin: 28px auto; display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; padding: 48px 28px; }
    .gym-pass-pink { background: #fdeff6; }
    .gym-pass-blue { background: #eef7fb; }
    .gym-pass img { width: auto; height: auto; max-width: 100%; display: block; margin: 0 auto; }
    .gym-price { color: #c500b5; font-weight: 700; font-size: 20px; }
    .gym-pass a { color: #e00086; }
    .gym-quote { min-height: 360px; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; background: #111 center / cover no-repeat; position: relative; }
    .gym-quote::before { content: ""; position: absolute; inset: 0; background: rgba(20, 10, 40, 0.45); }
    .gym-quote-copy { position: relative; z-index: 1; max-width: 760px; padding: 40px 20px; }
    .gym-quote h2 { color: #fff; font-size: 44px; letter-spacing: 0.03em; margin: 0 0 10px; }
    .gym-group { background: #fbf6e8; padding: 64px 20px; }
    .gym-group-row { max-width: 1040px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1.2fr; gap: 20px; align-items: center; }
    .gym-group h2 { margin: 0 0 10px; font-size: 44px; color: #000; }
    .gym-group a { color: #e00086; }
    .gym-mosaic { display: grid; grid-template-columns: 1fr 1.4fr; gap: 10px; }
    .gym-mosaic img { width: 100%; height: 140px; object-fit: cover; display: block; }
    .gym-mosaic .tall { height: 290px; grid-row: span 2; }
    .gym-tour { text-align: center; padding: 64px 20px; }
    .gym-tour p { color: #777; max-width: 640px; margin: 0 auto 20px; }
    .gym-video { position: relative; max-width: 760px; margin: 0 auto; }
    .gym-video img { width: 100%; height: 380px; object-fit: cover; display: block; }
    .gym-play { position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); width: 68px; height: 68px; border-radius: 50%; background: rgba(0,0,0,0.55); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 28px; }
    .gym-trainers { background: #000; color: #fff; text-align: center; padding: 64px 20px; }
    .gym-trainers h2 { color: #fff; letter-spacing: 0.04em; font-size: 44px; }
    .gym-trainers p { max-width: 680px; margin: 0 auto 16px; }
    .gym-trainer-grid { max-width: 980px; margin: 28px auto 0; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .gym-trainer-grid img { width: 100%; height: 320px; object-fit: cover; }
    .gym-clients { background: #e6e6e6; text-align: center; padding: 64px 20px; }
    .gym-clients h2 { margin-bottom: 16px; }
    .gym-review { max-width: 720px; margin: 0 auto; background: #fff; padding: 28px; }
    .gym-review h3 { margin: 12px 0 0; }
    .gym-find { text-align: center; padding: 64px 20px 40px; }
    .gym-find p { max-width: 720px; margin: 0 auto 16px; color: #444; }
    .gym-find > p:first-of-type { font-size: 24px; color: #000; }
    .gym-map { display: block; width: 735px; max-width: 100%; height: 400px; min-height: 400px; margin: 16px auto; border: 0; }
    .gym-now { background: #000; color: #fff; text-align: center; padding: 72px 20px; }
    .gym-now h2 { color: #fff; font-size: 52px; letter-spacing: 0.04em; margin: 0 0 18px; }
    .gym-now .gym-btn { box-sizing: border-box; display: inline-flex; align-items: center; justify-content: center; width: 191px; height: 63px; padding: 0; background: #c500b5; color: #fff; font-size: 18px; }
    .gym-footer { background: #000; color: #fff; text-align: center; padding: 28px 20px 18px; }
    .gym-social { display: flex; justify-content: center; gap: 18px; }
    .gym-social a { color: #c500b5; display: inline-flex; }
    .gym-social svg { width: 37px; height: 19px; fill: currentColor; display: block; }
    .gym-copy { background: transparent; color: #fff; text-align: center; margin: 14px 0 0; padding: 0; font-size: 14px; }
    @media (max-width: 1024px) {
        .gym-burger { display: inline-flex; }
        .gym-bar { box-sizing: border-box; min-height: 91px; padding: 20px; }
        .gym-bar > nav { display: none; }
        .gym-header.is-open .gym-bar > nav { display: block; position: absolute; left: 0; right: 0; top: 100%; background: #000; padding: 8px 20px 16px; z-index: 6; }
        .gym-header.is-open .gym-nav { display: flex; flex-direction: column; align-items: flex-start; }
        .gym-pass, .gym-group-row, .gym-trainer-grid, .gym-footer-bar { display: block; }
        .gym-mosaic .tall { height: 180px; grid-row: auto; }
    }
/* mw-menu-close */
.gym-header.is-open .gym-burger { position: relative; }
.gym-header.is-open .gym-burger span { visibility: hidden; }
.gym-header.is-open .gym-burger::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="gym" id="top">
    <header class="gym-header">
        <div class="gym-bar">
            <a class="gym-wordmark" href="#top">FIT POWER</a>
            <button class="gym-burger" type="button" aria-label="Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <nav aria-label="Primary">
                <ul class="gym-nav">
                    <li><a href="#top">HOME</a></li>
                    <li><a href="#pricing">PRICING</a></li>
                    <li><a href="#contact">CONTACT US</a></li>
                    <li><a href="#team">TEAM</a></li>
                    <li><a href="#classes">CLASSES</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="gym-hero" style="background-image: url('{{ template_asset('img/gym/hero-torso.jpg') }}?v=2');">
        <video autoplay muted loop playsinline poster="{{ template_asset('img/gym/hero-torso.jpg') }}?v=2">
            <source src="{{ template_asset('img/gym/hero.mp4') }}?v=2" type="video/mp4">
        </video>
        <div class="gym-hero-copy">
            <h1>TRAIN BETTER<br>LIVE BETTER</h1>
            <p>Leave application now and get -20% discount<br>for your first month</p>
        </div>
    </section>

    <section class="gym-about" id="about">
        <h2>FIT POWER & SPA</h2>
        <p>FitPower Fitness & SPA is the largest fitness brand in Europe.</p>
        <p>With it's 5 consecutive awards for the best fitness club, 10 ultra-modern locations, over 100 highly qualified coaches and ten thousand club members, Fit Fitness & Spa is a clear leader in the fitness and wellness industry. But let's leave the numbers for later and tell you what Fit Fitness & Spa really is.</p>
        <a class="gym-btn gym-btn-line" href="#about">ABOUT US</a>
    </section>

    <section class="gym-feature" aria-label="Member training">
        <img src="{{ template_asset('img/gym/plank.jpg') }}" alt="Athlete holding a plank under neon light">
    </section>

    <section class="gym-cards" id="pricing">
        <h2>MEMBER CARDS</h2>
        <p class="gym-lead">Take advantage of a 40% price discount until the end of this month.<br><a href="#pricing">See current prices here</a></p>
        <article class="gym-pass gym-pass-pink">
            <div>
                <h3>UNLIMITED PASS</h3>
                <p class="gym-price">€ 49 EUR per month</p>
                <p>Special offer for all ladies. Use all equipment and workouts, plus sauna, massages and solarium at a promotional price. You can also pay online.</p>
            </div>
            <img src="{{ template_asset('img/gym/unlimited.jpg') }}?v=2" alt="Runner in colored gym light">
        </article>
        <article class="gym-pass gym-pass-blue">
            <img src="{{ template_asset('img/gym/cross-fit.jpg') }}?v=2" alt="Athlete with a rope and a neon triangle">
            <div>
                <h3>CROSS FIT PASS</h3>
                <p class="gym-price">€ 49 EUR per month</p>
                <p>Special offer for all ladies. Use all equipment and workouts, plus sauna, massages and solarium at a promotional price. You can also pay online.</p>
            </div>
        </article>
    </section>

    <section class="gym-quote" style="background-image: linear-gradient(rgba(10,10,30,0.35), rgba(10,10,30,0.45)), url('{{ template_asset('img/gym/rope-man.jpg') }}');">
        <div class="gym-quote-copy">
            <h2>THE ONLY PERSON YOU ARE DESTINED TO BECOME IS THE PERSON HAVE DEDICATED TO BE.</h2>
            <p>"Ralph Waldo Emerson."</p>
        </div>
    </section>

    <section class="gym-group" id="classes">
        <div class="gym-group-row">
            <div>
                <h2>GROUP TRAININGS.</h2>
                <p>Live better with our in-house chiropractor at The Centre and our new outdoor patio. Hit the virtual links or batting cages with our new 20+ sports simulator.</p>
                <p><a href="#team">Lean more</a></p>
            </div>
            <div class="gym-mosaic">
                <img src="{{ template_asset('img/gym/class-pair.jpg') }}" alt="Two people training with dumbbells">
                <img class="tall" src="{{ template_asset('img/gym/spin-class.jpg') }}" alt="Indoor cycling class">
                <img src="{{ template_asset('img/gym/kettlebell.jpg') }}" alt="Kettlebell swing in the gym">
            </div>
        </div>
    </section>

    <section class="gym-tour">
        <h2>TAKE A VIDEO TOUR OF THE GYM</h2>
        <p>With the latest and greatest workout equipment, knowledgable personal trainers, and fun group fitness classes, we're not shy about how much we love our gym.</p>
        <div class="gym-video">
            <img src="{{ template_asset('img/gym/gym-floor.jpg') }}" alt="Open gym floor">
            <span class="gym-play" aria-hidden="true">&#9658;</span>
        </div>
    </section>

    <section class="gym-trainers" id="team">
        <h2>START WITH OUR TRAINERS</h2>
        <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
        <a class="gym-btn" href="#contact">BOOK A TRAINING</a>
        <div class="gym-trainer-grid">
            <img src="{{ template_asset('img/gym/box-jump.jpg') }}" alt="Athlete training on a plyo box">
            <img src="{{ template_asset('img/gym/rope-stand.jpg') }}" alt="Trainer holding a battle rope">
        </div>
    </section>

    <section class="gym-clients">
        <h2>What do clients say</h2>
        <article class="gym-review">
            <p>If you are looking for a Workout Trainer/Coach - they have a super knowledgeable team to help you get to where you want to go with your workouts!! You will not be disappointed - entire staff is friendly and willing to help you with anything!! Great place to workout - Check it out!</p>
            <h3>Elliot H</h3>
        </article>
    </section>

    <section class="gym-find" id="contact">
        <h2>FIND YOUR FAVORITE GYM</h2>
        <p>In the heart of Bridge Park in London, FitPower Fitness is focused on delivering integrated health & wellness from the gym to the chiropractor and beyond.</p>
        <iframe class="gym-map" title="Cupertino" src="https://maps.google.com/maps?f=q&amp;hl=en&amp;q=One+Infinite+Loop%2C+Cupertino%2C+CA+95014%2C+United+States&amp;ie=UTF8&amp;z=14&amp;output=embed"></iframe>
        <p>Lacking motivation to get back into the gym?</p>
        <p>Back in the gym already but feel stagnated? Or maybe you're just looking for new inspiration for a the new year. Whatever your situation, reading words of wisdom from successful people can be super-inspiring.</p>
        <a class="gym-btn gym-btn-line" href="#classes">Our Classes</a>
    </section>

    <section class="gym-now">
        <h2>CHANGE YOUR BODY NOW!</h2>
        <a class="gym-btn" href="#contact">GET STARTED</a>
    </section>

    <footer class="gym-footer">
        <div class="gym-social">
            <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1z"/></svg></a>
            <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5a3.3 3.3 0 0 0 1.4-1.8 6.6 6.6 0 0 1-2.1.8 3.3 3.3 0 0 0-5.6 3 9.3 9.3 0 0 1-6.8-3.4 3.3 3.3 0 0 0 1 4.4 3.3 3.3 0 0 1-1.5-.4v.1a3.3 3.3 0 0 0 2.6 3.2 3.3 3.3 0 0 1-1.5.1 3.3 3.3 0 0 0 3.1 2.3A6.6 6.6 0 0 1 4 17.5 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4A6.5 6.5 0 0 0 20 7.4z"/></svg></a>
            <a href="https://linkedin.com/in/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 9H3.7v11h2.8V9zM5.1 3.3A1.7 1.7 0 1 0 5.1 6.7 1.7 1.7 0 0 0 5.1 3.3zM20.3 13.4c0-3.2-1.7-4.7-4-4.7-1.8 0-2.6 1-3.1 1.7V9H10.4c0 1.8 0 11 0 11h2.8v-6.1c0-.3 0-.7.1-1 .3-.7.9-1.4 2-1.4 1.4 0 2 1.1 2 2.6V20h2.8v-6.6h.2z"/></svg></a>
        </div>
        <p class="gym-copy">© All Rights Reserved.</p>
    </footer>
</div>
<script>
    document.querySelector('.gym-burger').addEventListener('click', function () {
        var header = document.querySelector('.gym-header');
        var open = header.classList.toggle('is-open');
        this.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
</script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.gym-header');
    var btn = document.querySelector('.gym-burger');
    var nav = document.querySelector('.gym-nav');
    if (!root || !nav) return;
    function isOpen() { return root.classList.contains('is-open'); }
    function closeMenu() {
        root.classList.remove('is-open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</div>
@endsection
