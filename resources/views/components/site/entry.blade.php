{{--
    The opening of the site, once per visit: golden doors open onto the page itself and the camera
    walks through until the page fills the screen. The film is rendered in Blender from
    resources/art/gate.py. Its lower half is a mask of the open doorway; drawing the two together
    leaves the doorway clear, so the real page behind shows through. A click, key or scroll ends it.
--}}
<div class="entry" aria-hidden="true" onclick="ggEnter()">
    <img class="entry-film" alt="">
    <canvas class="entry-film"></canvas>
</div>
<script>
    // On a slow connection, or where films may not play by themselves, the site simply opens without it.
    (function (root, still, canvas) {
        if (! root.classList.contains('gate-in')) return;
        var tall = matchMedia('(max-aspect-ratio: 1/1)').matches;
        var skip = function () { root.classList.add('gate-skip'); setTimeout(ggEnter, 400); };
        var late = setTimeout(skip, 2500);
        still.src = tall ? @js(versioned('images/gate/tall.webp')) : @js(versioned('images/gate/wide.webp'));

        var gl = canvas.getContext('webgl', { alpha: true, antialias: false });
        if (! gl) return skip();
        canvas.width = tall ? 720 : 1440;
        canvas.height = tall ? 1280 : 810;
        gl.viewport(0, 0, canvas.width, canvas.height);
        var program = gl.createProgram();
        var part = function (type, code) { var s = gl.createShader(type); gl.shaderSource(s, code); gl.compileShader(s); gl.attachShader(program, s); };
        part(gl.VERTEX_SHADER, 'attribute vec2 p; varying vec2 at; void main() { at = p * .5 + .5; gl_Position = vec4(p, 0., 1.); }');
        part(gl.FRAGMENT_SHADER, 'precision highp float; varying vec2 at; uniform sampler2D film; uniform float light; void main() {'
            + 'float y = clamp(at.y, .002, .998) * .5;'
            + 'float open = smoothstep(.03, .97, texture2D(film, vec2(at.x, y)).r);'
            + 'vec3 gate = texture2D(film, vec2(at.x, y + .5)).rgb;'
            + 'gl_FragColor = vec4(gate * (1. - open) + vec3(1., .96, .85) * open * light, 1. - open + open * light); }');
        gl.linkProgram(program);
        gl.useProgram(program);
        gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
        gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
        gl.enableVertexAttribArray(0);
        gl.bindAttribLocation(program, 0, 'p');
        gl.vertexAttribPointer(gl.getAttribLocation(program, 'p'), 2, gl.FLOAT, false, 0, 0);
        gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
        gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL, true);

        var film = document.createElement('video');
        var next = function (run) { film.requestVideoFrameCallback ? film.requestVideoFrameCallback(run) : requestAnimationFrame(run); };
        var draw = function () {
            if (! root.classList.contains('gate-in')) return film.pause();
            if (film.readyState > 1) {
                gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, film);
                gl.uniform1f(gl.getUniformLocation(program, 'light'), .5 * Math.pow(Math.max(0, 1 - film.currentTime / 2.5), 1.5));
                gl.drawArrays(gl.TRIANGLES, 0, 3);
                if (! root.classList.contains('gate-ready')) {
                    clearTimeout(late);
                    // Header and page grow as one, around the same point of the screen.
                    document.querySelectorAll('body > header, body > main, body > footer').forEach(function (part) { part.style.setProperty('--top', part.offsetTop + 'px'); });
                    root.style.setProperty('--played', film.currentTime + 's');
                    root.classList.add('gate-ready');
                }
            }
            next(draw);
        };
        film.muted = film.playsInline = true;
        film.addEventListener('error', skip);
        film.addEventListener('ended', ggEnter);
        film.src = tall ? @js(versioned('images/gate/tall.mp4')) : @js(versioned('images/gate/wide.mp4'));
        next(draw);
        // Wait for the page below, which is what the doors open onto.
        document.addEventListener('DOMContentLoaded', function () { film.play().catch(skip); });
    })(document.documentElement, document.querySelector('img.entry-film'), document.querySelector('canvas.entry-film'));
</script>
