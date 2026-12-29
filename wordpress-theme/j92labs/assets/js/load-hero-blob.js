/* Loads Three.js and the homepage blob once the page itself has finished
   loading, so the 600 KB library never delays the text or first paint. */
(function () {
  "use strict";

  var files = window.j92HeroBlob || [];

  function load(index) {
    if (index >= files.length) {
      return;
    }
    var script = document.createElement("script");
    script.src = files[index];
    script.onload = function () {
      load(index + 1);
    };
    document.body.appendChild(script);
  }

  function start() {
    if ("requestIdleCallback" in window) {
      window.requestIdleCallback(function () { load(0); }, { timeout: 1500 });
    } else {
      window.setTimeout(function () { load(0); }, 200);
    }
  }

  if (document.readyState === "complete") {
    start();
  } else {
    window.addEventListener("load", start);
  }
})();
