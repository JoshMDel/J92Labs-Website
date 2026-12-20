/* ==========================================================================
   J92 Labs — homepage hero "blob" visual
   A slowly rotating, noise-displaced point-cloud sphere rendered with
   Three.js. Pure progressive enhancement: if Three.js fails to load (CDN
   blocked, offline, etc.) or WebGL isn't available, this script simply does
   nothing — the hero's text and layout are already complete without it.
   Paused off-screen and under prefers-reduced-motion for battery/CPU.
   ========================================================================== */

(function () {
  "use strict";

  var canvas = document.querySelector(".hero-blob-canvas");
  if (!canvas || typeof window.THREE === "undefined") {
    return;
  }

  var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var isSmallScreen = window.matchMedia("(max-width: 900px)").matches;

  var renderer;
  try {
    renderer = new THREE.WebGLRenderer({
      canvas: canvas,
      alpha: true,
      antialias: true,
    });
  } catch (e) {
    return; // WebGL unavailable — leave the (empty) canvas out of the layout
  }

  /* ------------------------------------------------------------------------
     Classic 3D Perlin noise (Ken Perlin's reference implementation, public
     domain). Small and dependency-free — just enough to make the sphere's
     surface undulate like flowing fabric instead of pulsing uniformly.
     ------------------------------------------------------------------------ */
  var Noise = (function () {
    var p = new Uint8Array(512);
    var permutation = [
      151, 160, 137, 91, 90, 15, 131, 13, 201, 95, 96, 53, 194, 233, 7, 225, 140, 36, 103, 30,
      69, 142, 8, 99, 37, 240, 21, 10, 23, 190, 6, 148, 247, 120, 234, 75, 0, 26, 197, 62, 94,
      252, 219, 203, 117, 35, 11, 32, 57, 177, 33, 88, 237, 149, 56, 87, 174, 20, 125, 136, 171,
      168, 68, 175, 74, 165, 71, 134, 139, 48, 27, 166, 77, 146, 158, 231, 83, 111, 229, 122, 60,
      211, 133, 230, 220, 105, 92, 41, 55, 46, 245, 40, 244, 102, 143, 54, 65, 25, 63, 161, 1,
      216, 80, 73, 209, 76, 132, 187, 208, 89, 18, 169, 200, 196, 135, 130, 116, 188, 159, 86,
      164, 100, 109, 198, 173, 186, 3, 64, 52, 217, 226, 250, 124, 123, 5, 202, 38, 147, 118, 126,
      255, 82, 85, 212, 207, 206, 59, 227, 47, 16, 58, 17, 182, 189, 28, 42, 223, 183, 170, 213,
      119, 248, 152, 2, 44, 154, 163, 70, 221, 153, 101, 155, 167, 43, 172, 9, 129, 22, 39, 253,
      19, 98, 108, 110, 79, 113, 224, 232, 178, 185, 112, 104, 218, 246, 97, 228, 251, 34, 242,
      193, 238, 210, 144, 12, 191, 179, 162, 241, 81, 51, 145, 235, 249, 14, 239, 107, 49, 192,
      214, 31, 181, 199, 106, 157, 184, 84, 204, 176, 215, 121, 50, 45, 127, 4, 150, 254, 138,
      236, 205, 93, 222, 114, 67, 29, 24, 72, 243, 141, 128, 195, 78, 66, 215, 61, 156, 180,
    ];
    for (var i = 0; i < 256; i++) {
      p[i] = p[i + 256] = permutation[i];
    }
    function fade(t) {
      return t * t * t * (t * (t * 6 - 15) + 10);
    }
    function lerp(t, a, b) {
      return a + t * (b - a);
    }
    function grad(hash, x, y, z) {
      var h = hash & 15;
      var u = h < 8 ? x : y;
      var v = h < 4 ? y : h === 12 || h === 14 ? x : z;
      return (h & 1 ? -u : u) + (h & 2 ? -v : v);
    }
    return {
      noise3: function (x, y, z) {
        var X = Math.floor(x) & 255;
        var Y = Math.floor(y) & 255;
        var Z = Math.floor(z) & 255;
        x -= Math.floor(x);
        y -= Math.floor(y);
        z -= Math.floor(z);
        var u = fade(x);
        var v = fade(y);
        var w = fade(z);
        var A = p[X] + Y;
        var AA = p[A] + Z;
        var AB = p[A + 1] + Z;
        var B = p[X + 1] + Y;
        var BA = p[B] + Z;
        var BB = p[B + 1] + Z;
        return lerp(
          w,
          lerp(
            v,
            lerp(u, grad(p[AA], x, y, z), grad(p[BA], x - 1, y, z)),
            lerp(u, grad(p[AB], x, y - 1, z), grad(p[BB], x - 1, y - 1, z))
          ),
          lerp(
            v,
            lerp(u, grad(p[AA + 1], x, y, z - 1), grad(p[BA + 1], x - 1, y, z - 1)),
            lerp(u, grad(p[AB + 1], x, y - 1, z - 1), grad(p[BB + 1], x - 1, y - 1, z - 1))
          )
        );
      },
    };
  })();

  /* ------------------------------------------------------------------------
     Scene setup
     ------------------------------------------------------------------------ */
  var scene = new THREE.Scene();
  var camera = new THREE.PerspectiveCamera(45, 1, 0.1, 10);
  camera.position.z = 3.4;

  var detail = isSmallScreen ? 3 : 4; // icosphere subdivision: fewer points on small screens
  var radius = 1.35;
  var geometry = new THREE.IcosahedronGeometry(radius, detail);

  var basePositions = geometry.attributes.position.array.slice(); // pristine sphere, never mutated
  var displayPositions = geometry.attributes.position.array; // mutated every frame
  var vertexCount = basePositions.length / 3;

  var colors = new Float32Array(vertexCount * 3);
  geometry.setAttribute("color", new THREE.BufferAttribute(colors, 3));

  // Brand gradient: cyan-blue highlight -> core blue -> soft purple shadow,
  // matching the site's blue rebrand plus the existing purple accent glow.
  var colorA = new THREE.Color(0x22d3ee); // cyan highlight
  var colorB = new THREE.Color(0x2563eb); // brand blue
  var colorC = new THREE.Color(0x8b5cf6); // purple shadow
  var tmpColor = new THREE.Color();

  function circleSprite() {
    var size = 64;
    var c = document.createElement("canvas");
    c.width = c.height = size;
    var ctx = c.getContext("2d");
    var g = ctx.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
    g.addColorStop(0, "rgba(255,255,255,1)");
    g.addColorStop(0.5, "rgba(255,255,255,0.6)");
    g.addColorStop(1, "rgba(255,255,255,0)");
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, size, size);
    var tex = new THREE.CanvasTexture(c);
    tex.needsUpdate = true;
    return tex;
  }

  var material = new THREE.PointsMaterial({
    size: isSmallScreen ? 0.032 : 0.026,
    map: circleSprite(),
    vertexColors: true,
    transparent: true,
    opacity: 0.92,
    depthWrite: false,
    blending: THREE.AdditiveBlending,
    sizeAttenuation: true,
  });

  var points = new THREE.Points(geometry, material);
  scene.add(points);

  var noiseScale = 1.6; // spatial frequency of the surface undulation
  var displaceAmount = 0.26; // how far points travel along their normal

  function updateGeometry(time) {
    for (var i = 0; i < vertexCount; i++) {
      var ix = i * 3;
      var bx = basePositions[ix];
      var by = basePositions[ix + 1];
      var bz = basePositions[ix + 2];

      var n = Noise.noise3(
        bx * noiseScale + time,
        by * noiseScale + time * 0.8,
        bz * noiseScale + time * 0.6
      );

      var scale = 1 + n * displaceAmount;
      displayPositions[ix] = bx * scale;
      displayPositions[ix + 1] = by * scale;
      displayPositions[ix + 2] = bz * scale;

      // Colour follows the same noise value so the gradient visibly
      // "flows" across the surface as it deforms, rather than being fixed
      // to static world position.
      var t = (n + 1) / 2; // 0..1
      if (t < 0.5) {
        tmpColor.copy(colorA).lerp(colorB, t * 2);
      } else {
        tmpColor.copy(colorB).lerp(colorC, (t - 0.5) * 2);
      }
      colors[ix] = tmpColor.r;
      colors[ix + 1] = tmpColor.g;
      colors[ix + 2] = tmpColor.b;
    }
    geometry.attributes.position.needsUpdate = true;
    geometry.attributes.color.needsUpdate = true;
  }

  /* ------------------------------------------------------------------------
     Sizing — square canvas sized to its wrapper, capped DPR for performance
     ------------------------------------------------------------------------ */
  function resize() {
    var rect = canvas.parentElement.getBoundingClientRect();
    var size = Math.max(1, Math.min(rect.width, rect.height || rect.width));
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    renderer.setPixelRatio(dpr);
    renderer.setSize(rect.width, rect.height || rect.width, true);
    camera.aspect = (rect.width || size) / (rect.height || size);
    camera.updateProjectionMatrix();
  }

  window.addEventListener("resize", resize);
  resize();

  /* ------------------------------------------------------------------------
     Pause off-screen / when the tab isn't visible, same budget-conscious
     pattern the rest of the site's canvas effects follow.
     ------------------------------------------------------------------------ */
  var isVisible = true;
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(
      function (entries) {
        isVisible = entries[0].isIntersecting;
      },
      { threshold: 0.01 }
    );
    io.observe(canvas);
  }

  var running = true;
  document.addEventListener("visibilitychange", function () {
    running = document.visibilityState === "visible";
  });

  var clock = new THREE.Clock();

  function renderStaticFrame() {
    updateGeometry(0);
    renderer.render(scene, camera);
  }

  if (prefersReducedMotion) {
    renderStaticFrame();
    return; // no animation loop at all — respects the user's OS setting
  }

  function animate() {
    requestAnimationFrame(animate);
    if (!running || !isVisible) {
      return;
    }
    var t = clock.getElapsedTime() * 0.12;
    updateGeometry(t);
    points.rotation.y += 0.0022;
    points.rotation.x = Math.sin(t * 0.3) * 0.08;
    renderer.render(scene, camera);
  }

  animate();
})();
