<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dhun — Discover Your Sound</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0b0b0f;
  --surface:#15151c;
  --surface2:#1c1c25;
  --border:#ffffff14;
  --text:#f4f4f7;
  --muted:#8e8e9e;
  --accent:#c6ff55;
  --glow:#7a3cff;
}
body{
  font-family:'Space Grotesk',system-ui,sans-serif;
  color:var(--text);
  background:var(--bg);
  overflow-x:hidden;
}
body::before{
  content:'';
  position:fixed;inset:-25%;
  z-index:-1;pointer-events:none;
  background:
    radial-gradient(circle at 18% 15%,#7a3cff55,transparent 42%),
    radial-gradient(circle at 85% 25%,#c6ff5530,transparent 35%),
    radial-gradient(circle at 50% 90%,#ff6fb520,transparent 40%);
  opacity:.55;
  animation:drift 16s ease-in-out infinite alternate;
}
@keyframes drift{to{transform:translate(4%,3%) scale(1.06)}}
a{color:inherit;text-decoration:none}
.wrap{width:min(1120px,92%);margin:auto}

/* Nav */
nav{display:flex;justify-content:space-between;align-items:center;height:78px;position:sticky;top:0;z-index:40;background:color-mix(in srgb,var(--bg) 82%,transparent);backdrop-filter:blur(14px);border-bottom:1px solid var(--border)}
.logo{font-size:27px;font-weight:700;letter-spacing:-1.5px}
.logo span{color:var(--accent)}
.links{display:flex;align-items:center;gap:22px;font-size:14px;color:var(--muted)}
.links a:hover{color:var(--accent)}
.pill{display:inline-block;border:0;border-radius:99px;padding:10px 20px;background:var(--accent);color:#0b0b0f;font:inherit;font-weight:700;cursor:pointer;transition:transform .15s,box-shadow .15s}
.pill:hover{transform:translateY(-1px);box-shadow:0 0 22px #c6ff5540}
.ghost{background:transparent;color:var(--text);border:1px solid #ffffff30}
.ghost:hover{background:#fff;color:#0b0b0f;border-color:#fff}

/* Hero */
.hero{text-align:center;padding:72px 0 48px}
.tag{display:inline-block;font-size:12px;letter-spacing:1.1px;text-transform:uppercase;color:var(--accent);border:1px solid #c6ff5540;background:#c6ff5512;padding:6px 14px;border-radius:99px;margin-bottom:20px;font-weight:600}
h1{font-size:clamp(42px,8vw,78px);line-height:1.05;letter-spacing:-3.5px;margin-bottom:14px;font-weight:700}
h1 span{
  background:linear-gradient(90deg,#c6ff55,#55e6ff,#ff6fb5,#c6ff55);
  background-size:300%;
  -webkit-background-clip:text;background-clip:text;color:transparent;
  animation:shine 7s linear infinite;
}
@keyframes shine{to{background-position:300%}}
.muted{color:var(--muted)}
.eq{display:flex;justify-content:center;align-items:flex-end;gap:5px;height:38px;margin:22px auto 8px}
.eq i{width:5px;height:100%;border-radius:4px;background:linear-gradient(to top,var(--accent),var(--glow));transform-origin:bottom;animation:beat .85s ease-in-out infinite alternate}
.eq i:nth-child(1){animation-delay:.05s}.eq i:nth-child(2){animation-delay:.18s}
.eq i:nth-child(3){animation-delay:.08s}.eq i:nth-child(4){animation-delay:.25s}
.eq i:nth-child(5){animation-delay:.12s}.eq i:nth-child(6){animation-delay:.3s}
.eq i:nth-child(7){animation-delay:.15s}
@keyframes beat{from{transform:scaleY(.18)}to{transform:scaleY(1)}}

#search{
  width:100%;max-width:560px;margin:26px auto 16px;display:block;
  padding:16px 24px;border-radius:99px;border:1px solid #ffffff20;
  background:color-mix(in srgb,var(--surface) 85%,transparent);
  color:#fff;font:inherit;backdrop-filter:blur(10px);
  transition:border-color .25s,box-shadow .25s;
}
#search:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 4px #c6ff5525,0 0 36px #7a3cff40}
#search::placeholder{color:#66667a}

.actions{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:8px}
#status{min-height:22px;margin:12px 0 4px;font-size:14px}
#results{max-width:560px;margin:0 auto;text-align:left}
.row{display:block;padding:13px 18px;margin-top:7px;background:var(--surface);border:1px solid transparent;border-radius:12px;transition:background .2s,border-color .2s}
.row:hover{background:var(--surface2);border-color:#ffffff18}

/* Sections */
section{margin-bottom:70px}
h2{font-size:24px;letter-spacing:-.8px;margin-bottom:18px;font-weight:600}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:14px}

/* Genre cards */
.genre{
  position:relative;min-height:120px;padding:20px;border:0;border-radius:18px;
  color:#fff;font:inherit;font-size:20px;font-weight:700;text-align:left;cursor:pointer;
  overflow:hidden;transition:transform .25s,filter .25s;
}
.genre:hover{transform:translateY(-5px) scale(1.02);filter:brightness(1.12)}
.genre::after{
  content:'♪';position:absolute;right:4px;bottom:-28px;font-size:105px;
  opacity:.2;transform:rotate(16deg);transition:transform .3s cubic-bezier(.34,1.56,.64,1);pointer-events:none;
}
.genre:hover::after{transform:rotate(-8deg) scale(1.15)}

/* Artist cards */
.card{background:var(--surface);border:1px solid var(--border);padding:13px;border-radius:18px;transition:transform .25s,background .25s,border-color .25s}
.card:hover{transform:translateY(-5px);background:var(--surface2);border-color:#ffffff20}
.art{width:100%;aspect-ratio:1;border-radius:13px;object-fit:cover;display:grid;place-items:center;font-size:46px;font-weight:700;background:linear-gradient(135deg,#6d48b9,#c45d93);letter-spacing:-1px}
.card h3{margin:11px 0 3px;font-size:15px;font-weight:600}
.card small{font-size:12px;line-height:1.35;display:block;color:var(--muted)}

/* Recent */
#recent{display:flex;flex-wrap:wrap;gap:8px}
#recent .row{margin:0;border-radius:99px;padding:9px 16px;font-size:13px;color:var(--accent)}

/* Banner */
.banner{text-align:center;padding:48px 24px;border-radius:24px;background:linear-gradient(135deg,#3b2178,#7a2e63);position:relative;overflow:hidden}
.banner::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 70% 30%,#c6ff5520,transparent 50%);pointer-events:none}
.banner h2{margin-bottom:8px}
.banner p{margin-bottom:20px;opacity:.9}

footer{text-align:center;padding:36px 0 40px;color:#66667a;font-size:13px;border-top:1px solid var(--border)}

@media(prefers-reduced-motion:reduce){
  body::before,.eq i,h1 span{animation:none}
}
@media(max-width:640px){
  .optional{display:none}
  .grid{grid-template-columns:repeat(2,1fr)}
  h1{letter-spacing:-2px}
  .actions{flex-direction:column;align-items:center}
}
</style>
</head>
<body>
<nav class="wrap">
  <a href="/" class="logo">dhun<span>.</span></a>
  <div class="links">
    <a href="#genres" class="optional">Discover</a>
    <a href="#artists" class="optional">Artists</a>
    @auth
      <span>{{ auth()->user()->name }}</span>
      @if (Route::has('logout'))
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="pill ghost">Log out</button></form>
      @endif
    @else
      <a href="{{ Route::has('login') ? route('login') : '#' }}">Log in</a>
      <a href="{{ Route::has('register') ? route('register') : '#' }}" class="pill">Join Dhun</a>
    @endauth
  </div>
</nav>

<main class="wrap">
  <section class="hero">
    <div class="tag">✦ Your music universe</div>
    <h1>Find your <span>sound.</span><br>Feel your vibe.</h1>
    <p class="muted">Discover artists, explore new genres and build your own music world.</p>

    <div class="eq" aria-hidden="true">
      <i></i><i></i><i></i><i></i><i></i><i></i><i></i>
    </div>

    <input id="search" type="search" autocomplete="off" aria-label="Search artists" placeholder="Search your favourite artist...">

    <div class="actions">
      <button type="button" id="near" class="pill">Artists near you</button>
      <button type="button" id="surprise" class="pill ghost">Surprise me</button>
    </div>

    <p id="status" class="muted" aria-live="polite"></p>
    <div id="results"></div>
  </section>

  <section id="genres">
    <h2>Explore your vibe</h2>
    <div class="grid">
      @foreach (['Pop'=>'#a92c86','Rock'=>'#c2510f','Hip Hop'=>'#5b36c9','Jazz'=>'#0f766e','Folk'=>'#92600e','Electronic'=>'#3b3fa8'] as $genre => $colour)
        <button type="button" class="genre" data-genre="{{ strtolower($genre) }}" style="background:{{ $colour }}">{{ $genre }}</button>
      @endforeach
    </div>
  </section>

  <section id="recent-section" hidden>
    <h2>Recently viewed</h2>
    <div id="recent"></div>
  </section>

  <section id="artists">
    <h2>Featured artists</h2>
    <div class="grid">
      @forelse ($featured as $artist)
        <a href="/artists/{{ $artist->mbid }}" class="card">
          @if ($artist->image_path)
            <img class="art" src="{{ asset('storage/'.$artist->image_path) }}" alt="">
          @else
            <div class="art">{{ mb_strtoupper(mb_substr($artist->name, 0, 1)) }}</div>
          @endif
          <h3>{{ $artist->name }}</h3>
          <small class="muted">{{ Str::limit($artist->description, 50) }}</small>
        </a>
      @empty
        <p class="muted">No featured artists yet.</p>
      @endforelse
    </div>
  </section>

  @guest
  <section class="banner">
    <h2>Make Dhun yours</h2>
    <p>Create a free account to start your music journey.</p>
    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="pill">Join Dhun</a>
  </section>
  @endguest
</main>

<footer>© {{ date('Y') }} Dhun · Music data from MusicBrainz</footer>

<script>
const $ = id => document.getElementById(id);
let timer, controller;

function getRecent() {
  try { return JSON.parse(localStorage.getItem('recentArtists')) || []; }
  catch { return []; }
}

function artistLink(artist) {
  const a = document.createElement('a');
  a.href = '/artists/' + encodeURIComponent(artist.mbid);
  a.textContent = artist.name;
  a.className = 'row';
  a.addEventListener('click', () => {
    const list = [artist, ...getRecent().filter(x => x.mbid !== artist.mbid)].slice(0, 6);
    try { localStorage.setItem('recentArtists', JSON.stringify(list)); } catch {}
  });
  return a;
}

async function search(params) {
  controller?.abort();
  controller = new AbortController();
  $('status').textContent = 'Finding your music...';
  $('results').replaceChildren();
  try {
    const res = await fetch('/search/artists?' + new URLSearchParams(params),
      { headers: { Accept: 'application/json' }, signal: controller.signal });
    if (!res.ok) throw new Error();
    const artists = await res.json();
    $('status').textContent = artists.length ? '' : 'No artists found. Try another search.';
    $('results').replaceChildren(...artists.map(artistLink));
  } catch (e) {
    if (e.name !== 'AbortError') $('status').textContent = 'Search failed. Please try again.';
  }
}

$('search').addEventListener('input', e => {
  clearTimeout(timer);
  controller?.abort();
  const q = e.target.value.trim();
  $('status').textContent = '';
  $('results').replaceChildren();
  if (q.length >= 2) timer = setTimeout(() => search({ q }), 500);
});

const genres = [...document.querySelectorAll('.genre')];
genres.forEach(button => button.addEventListener('click', () => {
  clearTimeout(timer);
  search({ tag: button.dataset.genre });
  $('status').scrollIntoView({ behavior: 'smooth', block: 'center' });
}));
$('surprise').addEventListener('click', () => genres[Math.floor(Math.random() * genres.length)].click());

$('near').addEventListener('click', () => {
  const fail = () => $('status').textContent = 'We couldn’t get your location.';
  if (!navigator.geolocation) return fail();
  $('status').textContent = 'Finding where you are...';
  navigator.geolocation.getCurrentPosition(async ({ coords }) => {
    try {
      const res = await fetch('https://api.bigdatacloud.net/data/reverse-geocode-client?' +
        new URLSearchParams({ latitude: coords.latitude, longitude: coords.longitude }));
      const { countryCode } = await res.json();
      countryCode ? search({ country: countryCode }) : fail();
    } catch { fail(); }
  }, fail, { timeout: 10000 });
});

const recent = getRecent();
$('recent-section').hidden = !recent.length;
$('recent').append(...recent.map(artistLink));
</script>
</body>
</html>