@extends('templates.base::layouts.master')

@section('head')
<style>
    body.Fitpower .navigation-holder,
    body.Fitpower #footer-layout,
    body.Fitpower .mw-powered-by { display: none !important; }
    .gym { color: #222; background: #fff; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .gym h1, .gym h2, .gym h3, .gym p, .gym a, .gym li, .gym button { font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .gym a { text-decoration: none; }
    .gym-header { position: absolute; top: 0; left: 0; right: 0; z-index: 5; }
    .gym-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; max-width: 1180px; margin: 0 auto; padding: 18px 20px; }
    .gym-wordmark { color: #fff; font-weight: 800; letter-spacing: 0.04em; font-size: 20px; }
    .gym-nav { display: flex; gap: 18px; list-style: none; margin: 0; padding: 0; }
    .gym-nav a { color: #fff; font-size: 13px; letter-spacing: 0.06em; }
    .gym-btn { display: inline-block; background: #e00086; color: #fff; padding: 10px 16px; font-size: 13px; font-weight: 700; letter-spacing: 0.04em; border: 0; }
    .gym-btn:hover { background: #b8006c; color: #fff; }
    .gym-btn-line { background: #fff; color: #e00086; border: 1px solid #e00086; }
    .gym-hero { min-height: 620px; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; background: #2a1020 center / cover no-repeat; position: relative; }
    .gym-hero::before { content: ""; position: absolute; inset: 0; background: rgba(40, 0, 30, 0.28); }
    .gym-hero-copy { position: relative; z-index: 1; padding: 120px 20px 60px; }
    .gym-hero h1 { color: #fff; font-size: 58px; line-height: 0.95; margin: 0 0 16px; font-weight: 800; letter-spacing: 0.02em; }
    .gym-hero p { margin: 0; font-size: 16px; }
    .gym-about { background: #f4f4f4; text-align: center; padding: 72px 20px; }
    .gym-about h2, .gym-cards h2, .gym-tour h2, .gym-find h2 { font-size: 32px; margin: 0 0 12px; letter-spacing: 0.04em; }
    .gym-about p { max-width: 760px; margin: 0 auto 18px; color: #444; line-height: 1.6; }
    .gym-feature { background: #140816 center / cover no-repeat; min-height: 420px; display: flex; align-items: center; justify-content: center; }
    .gym-feature img { width: min(760px, 88%); height: 340px; object-fit: cover; display: block; }
    .gym-cards { padding: 28px 20px 10px; }
    .gym-cards .gym-lead { text-align: center; color: #666; }
    .gym-cards .gym-lead a { color: #e00086; }
    .gym-pass { max-width: 980px; margin: 28px auto; display: grid; grid-template-columns: 1fr 280px; gap: 28px; align-items: center; padding: 28px; }
    .gym-pass-pink { background: #fdeff6; }
    .gym-pass-blue { background: #eef7fb; grid-template-columns: 280px 1fr; }
    .gym-pass img { width: 100%; height: 220px; object-fit: cover; }
    .gym-price { color: #e00086; font-weight: 700; }
    .gym-pass a { color: #e00086; }
    .gym-quote { min-height: 360px; display: flex; align-items: center; justify-content: center; text-align: center; color: #fff; background: #111 center / cover no-repeat; position: relative; }
    .gym-quote::before { content: ""; position: absolute; inset: 0; background: rgba(20, 10, 40, 0.45); }
    .gym-quote-copy { position: relative; z-index: 1; max-width: 760px; padding: 40px 20px; }
    .gym-quote h2 { color: #fff; font-size: 26px; letter-spacing: 0.03em; margin: 0 0 10px; }
    .gym-group { background: #fbf6e8; padding: 64px 20px; }
    .gym-group-row { max-width: 1040px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1.2fr; gap: 20px; align-items: center; }
    .gym-group h2 { margin: 0 0 10px; }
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
    .gym-trainers h2 { color: #fff; letter-spacing: 0.04em; }
    .gym-trainers p { max-width: 680px; margin: 0 auto 16px; }
    .gym-trainer-grid { max-width: 980px; margin: 28px auto 0; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .gym-trainer-grid img { width: 100%; height: 320px; object-fit: cover; }
    .gym-clients { background: #e6e6e6; text-align: center; padding: 64px 20px; }
    .gym-clients h2 { margin-bottom: 16px; }
    .gym-review { max-width: 720px; margin: 0 auto; background: #fff; padding: 28px; }
    .gym-review h3 { margin: 12px 0 0; }
    .gym-find { text-align: center; padding: 64px 20px 40px; }
    .gym-find p { max-width: 720px; margin: 0 auto 16px; color: #444; }
    .gym-map { max-width: 760px; height: 220px; margin: 16px auto; background: linear-gradient(#ddd,#ddd) center/100% 10px no-repeat, linear-gradient(#ccc,#ccc) center/10px 100% no-repeat, #eee; display: flex; align-items: flex-end; justify-content: center; padding: 12px; }
    .gym-map strong { background: #fff; padding: 8px 12px; }
    .gym-now { background: #000; color: #fff; text-align: center; padding: 72px 20px; }
    .gym-now h2 { color: #fff; font-size: 36px; letter-spacing: 0.04em; margin: 0 0 18px; }
    .gym-footer { background: #111; color: #ddd; padding: 28px 20px; }
    .gym-footer-bar { max-width: 1040px; margin: 0 auto; display: flex; justify-content: space-between; gap: 16px; align-items: center; }
    .gym-footer a { color: #fff; }
    .gym-footer ul { display: flex; gap: 14px; list-style: none; margin: 0; padding: 0; }
    .gym-copy { background: #f6f6f6; color: #777; text-align: center; margin: 0; padding: 12px; font-size: 13px; }
    @media (max-width: 800px) {
        .gym-bar, .gym-pass, .gym-pass-blue, .gym-group-row, .gym-trainer-grid, .gym-footer-bar { display: block; }
        .gym-hero h1 { font-size: 36px; }
        .gym-nav { flex-wrap: wrap; margin-top: 8px; }
        .gym-mosaic .tall { height: 180px; grid-row: auto; }
    }
</style>
@endsection

@section('content')
<div class="gym" id="top">
    <header class="gym-header">
        <div class="gym-bar">
            <a class="gym-wordmark" href="#top">FIT POWER</a>
            <nav aria-label="Primary">
                <ul class="gym-nav">
                    <li><a href="#top">HOME</a></li>
                    <li><a href="#pricing">PRICING</a></li>
                    <li><a href="#contact">CONTACT US</a></li>
                    <li><a href="#team">TEAM</a></li>
                    <li><a href="#classes">CLASSES</a></li>
                </ul>
            </nav>
            <a class="gym-btn" href="#pricing">PRICING</a>
        </div>
    </header>

    <section class="gym-hero" style="background-image: linear-gradient(rgba(40,0,30,0.25), rgba(40,0,30,0.35)), url('{{ template_asset('img/gym/hero-portrait.jpg') }}');">
        <div class="gym-hero-copy">
            <h1>TRAIN BETTER<br>LIVE BETTER</h1>
            <p>Leave application now and get -20% discount for your first month</p>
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
                <p class="gym-price">€49 per month</p>
                <p>Special offer for all ladies. Use all equipment and workouts, plus sauna, massages and solarium at a promotional price. You can also pay online.</p>
            </div>
            <img src="{{ template_asset('img/gym/runner.jpg') }}" alt="Runner in colored gym light">
        </article>
        <article class="gym-pass gym-pass-blue">
            <img src="{{ template_asset('img/gym/rope-woman.jpg') }}" alt="Athlete with a battle rope">
            <div>
                <h3>CROSS FIT PASS</h3>
                <p class="gym-price">€49 per month</p>
                <p>Special offer for all ladies. Use all equipment and workouts, plus sauna, massages and solarium at a promotional price. You can also pay online.</p>
                <p><a href="#classes">Learn More</a></p>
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
        <p>Knowledgable personal trainers and fun group fitness classes, from the first session.</p>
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
        <div class="gym-map"><strong>Bridge Park, London</strong></div>
        <p>Lacking motivation to get back into the gym?</p>
        <p>Back in the gym already but feel stagnated? Or maybe you're just looking for new inspiration for a the new year. Whatever your situation, reading words of wisdom from successful people can be super-inspiring.</p>
        <a class="gym-btn gym-btn-line" href="#classes">Our Classes</a>
    </section>

    <section class="gym-now">
        <h2>CHANGE YOUR BODY NOW!</h2>
        <a class="gym-btn" href="#contact">GET STARTED</a>
    </section>

    <footer class="gym-footer">
        <div class="gym-footer-bar">
            <strong>FIT POWER</strong>
            <ul>
                <li><a href="#top">HOME</a></li>
                <li><a href="#pricing">PRICING</a></li>
                <li><a href="#contact">CONTACT US</a></li>
                <li><a href="#team">TEAM</a></li>
                <li><a href="#classes">CLASSES</a></li>
            </ul>
        </div>
    </footer>
    <p class="gym-copy">© All Rights Reserved. FIT POWER</p>
</div>
@endsection
