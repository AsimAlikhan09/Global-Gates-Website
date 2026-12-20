{{--
    The opening of the site, once per visit: golden doors part on one country after another, a
    plane flies out, and the camera passes through the light onto the page that is already there.
    Pure CSS, about three and a half seconds; a click, key or scroll ends it. The wall and doors are
    pictures of resources/svg/gate, because drawing them live held back the first paint by a second. Drawn on a 1600 x 1000 stage, gate in the centre.
--}}
<div class="entry" aria-hidden="true" onclick="document.documentElement.classList.remove('gate-in')">
    <div class="entry-scene">
        <div class="entry-gate">
            @foreach (['au', 'nz', 'ie', 'us'] as $place)<img src="{{ versioned('images/photos/'.$place.'-xs.webp') }}" alt="" loading="lazy" class="entry-view" style="--t: {{ $loop->index }}">@endforeach
            <i class="entry-glow"></i>
            <i class="entry-rays"></i>
            <img src="{{ versioned('images/gate/door-left.webp') }}" alt="" loading="lazy" class="entry-door entry-door-left" data-gate>
            <img src="{{ versioned('images/gate/door-right.webp') }}" alt="" loading="lazy" class="entry-door entry-door-right" data-gate>
            <i class="entry-sheen"></i>
        </div>
        <img src="{{ versioned('images/gate/wall.webp') }}" alt="" loading="lazy" class="entry-wall" data-gate>
        <svg class="entry-wall" viewBox="0 0 1600 1000" preserveAspectRatio="xMidYMid slice">
            <g fill="#fff" class="entry-stars"><circle cx="180" cy="150" r="2"/><circle cx="330" cy="310" r="1.500"/><circle cx="420" cy="90" r="2.500"/><circle cx="520" cy="230" r="1.500"/><circle cx="610" cy="120" r="2"/><circle cx="90" cy="420" r="1.500"/><circle cx="960" cy="80" r="1.500"/><circle cx="1060" cy="210" r="2.500"/><circle cx="1180" cy="110" r="1.500"/><circle cx="1290" cy="330" r="2"/><circle cx="1400" cy="170" r="2.500"/><circle cx="1510" cy="390" r="1.500"/><circle cx="1120" cy="430" r="1.500"/><circle cx="480" cy="470" r="2"/></g>
            <g class="entry-lamps" fill="#FFF3C4"><circle cx="588" cy="817" r="5"/><circle cx="1012" cy="817" r="5"/><circle cx="527" cy="872" r="7"/><circle cx="1073" cy="872" r="7"/><circle cx="450" cy="941" r="9"/><circle cx="1150" cy="941" r="9"/></g>
        </svg>
    </div>
    <i class="entry-bloom"></i>
    <p class="entry-name" dir="ltr">Global Gates</p>
    <svg class="entry-plane" viewBox="0 0 120 120"><path fill="#fff" d="M60 4c5 0 8 9 8 20v20l46 28v10L68 70v26l14 11v8l-22-6-22 6v-8l14-11V70L6 82V72l46-28V24C52 13 55 4 60 4Z"/><path fill="#E3C567" d="M60 4c5 0 8 9 8 20v4H52v-4C52 13 55 4 60 4Z"/></svg>
</div>
<script>
    // Starts once the doors are ready; on a slow connection the site simply opens without them.
    (function (root, parts) {
        if (! root.classList.contains('gate-in')) return;
        var late = setTimeout(function () { root.classList.remove('gate-in'); }, 1500);
        parts.forEach(function (part) { part.loading = 'eager'; });
        Promise.all([parts[0].decode(), parts[1].decode(), parts[2].decode()]).then(function () { clearTimeout(late); root.classList.add('gate-ready'); }, function () { root.classList.remove('gate-in'); });
    })(document.documentElement, document.querySelectorAll('[data-gate]'));
</script>
