/* Portfolio front-end: language switch, robot eyes, assistant console. */
(function () {
  "use strict";
  var root = document.documentElement;
  var body = document.body;
  var data = window.__PORTFOLIO || {};
  var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- Language ---------- */
  function storedLang() {
    try { return localStorage.getItem("ty-lang"); } catch (e) { return null; }
  }
  function setLang(lang) {
    root.setAttribute("data-lang", lang);
    root.setAttribute("lang", lang);
    var input = document.getElementById("q");
    if (input) input.placeholder = input.getAttribute("data-ph-" + lang) || "";
    try { localStorage.setItem("ty-lang", lang); } catch (e) { /* storage unavailable */ }
  }
  function currentLang() { return root.getAttribute("data-lang") === "en" ? "en" : "tr"; }
  var initial = storedLang() || ((navigator.language || "tr").toLowerCase().indexOf("tr") === 0 ? "tr" : "en");
  setLang(initial);
  var langBtn = document.querySelector(".lang");
  if (langBtn) langBtn.addEventListener("click", function () { setLang(currentLang() === "tr" ? "en" : "tr"); });

  /* ---------- Robot ---------- */
  var bot = document.querySelector(".bot");
  if (bot && !reduceMotion) {
    var eyes = Array.prototype.slice.call(bot.querySelectorAll(".eye"));
    window.addEventListener("pointermove", function (ev) {
      var box = bot.getBoundingClientRect();
      var scale = box.width / 220;
      eyes.forEach(function (eye) {
        var cx = box.left + Number(eye.getAttribute("data-cx")) * scale;
        var cy = box.top + Number(eye.getAttribute("data-cy")) * scale;
        var dx = ev.clientX - cx, dy = ev.clientY - cy;
        var dist = Math.sqrt(dx * dx + dy * dy) || 1;
        var reach = Math.min(6.5, dist / 30);
        eye.querySelector(".pupil").style.transform =
          "translate(" + (dx / dist * reach).toFixed(2) + "px," + (dy / dist * reach).toFixed(2) + "px)";
      });
    }, { passive: true });
    (function blinkLoop() {
      setTimeout(function () {
        bot.classList.add("blink");
        setTimeout(function () { bot.classList.remove("blink"); blinkLoop(); }, 150);
      }, 4000 + Math.random() * 4000);
    })();
  }

  /* ---------- Assistant (local fallback, same rules as the server) ---------- */
  function fold(text) {
    return String(text).toLocaleLowerCase("tr").normalize("NFD").replace(/[\u0300-\u036f]/g, "")
      .replace(/ı/g, "i").replace(/[^a-z0-9 ]+/g, " ").replace(/\s+/g, " ").trim();
  }
  function score(question, keywords) {
    var q = fold(question), tokens = q.split(" "), s = 0;
    keywords.forEach(function (raw) {
      var k = fold(raw);
      if (!k) return;
      if (k.indexOf(" ") !== -1) { if ((" " + q + " ").indexOf(" " + k) !== -1) s += 1; return; }
      for (var i = 0; i < tokens.length; i++) {
        if (k.length <= 3 ? tokens[i] === k : tokens[i].indexOf(k) === 0) { s += 1; return; }
      }
    });
    return s;
  }
  function localAnswer(question, lang) {
    var a = data.assistant || {}, best = null, bestScore = 0;
    (a.intents || []).forEach(function (intent) {
      var s = score(question, intent.keywords);
      if (s > bestScore) { best = intent; bestScore = s; }
    });
    if (!best) return { answer: (a.fallback || {})[lang] || "", intent: "fallback", source: "browser" };
    var text = best.answer[lang];
    text = text.replace("{runtime_tr}", (data.runtime || {}).answer_tr || "").replace("{runtime_en}", (data.runtime || {}).answer_en || "");
    return { answer: text, intent: best.id, source: "browser" };
  }

  var log = document.querySelector(".log");
  var form = document.querySelector(".ask");
  var input = document.getElementById("q");
  var busy = false;

  function addMessage(cls, text, source) {
    var li = document.createElement("li");
    li.className = "msg " + cls;
    var span = document.createElement("span");
    li.appendChild(span);
    log.appendChild(li);
    if (cls === "user-msg" || reduceMotion) {
      span.textContent = text;
      finish();
    } else {
      var i = 0;
      (function type() {
        i = Math.min(text.length, i + 3);
        span.textContent = text.slice(0, i);
        log.scrollTop = log.scrollHeight;
        if (i < text.length) setTimeout(type, 12); else finish();
      })();
    }
    function finish() {
      if (source) {
        var src = document.createElement("small");
        src.className = "src";
        src.textContent = source;
        li.appendChild(src);
      }
      log.scrollTop = log.scrollHeight;
    }
  }

  function sourceLabel(res, lang) {
    if (res.source === "browser") return lang === "tr" ? "Cevap kaynağı: tarayıcı (JavaScript)" : "Answered by: browser (JavaScript)";
    var where = res.source === "laravel" ? "Laravel" : "Cloudflare Worker";
    return (lang === "tr" ? "Cevap kaynağı: " : "Answered by: ") + where + " /api/ask";
  }

  function ask(question) {
    question = (question || "").trim();
    if (!question || busy) return;
    busy = true;
    var lang = currentLang();
    addMessage("user-msg", question);
    if (bot) bot.classList.add("thinking");
    var done = function (res) {
      if (bot) bot.classList.remove("thinking");
      addMessage("bot-msg", res.answer, sourceLabel(res, lang));
      busy = false;
    };
    if (body.getAttribute("data-api") === "server") {
      var base = body.getAttribute("data-api-base") || "";
      fetch(base + "api/ask?lang=" + lang + "&q=" + encodeURIComponent(question), { headers: { Accept: "application/json" } })
        .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
        .then(done)
        .catch(function () { done(localAnswer(question, lang)); });
    } else {
      setTimeout(function () { done(localAnswer(question, lang)); }, reduceMotion ? 0 : 350);
    }
  }

  if (form) form.addEventListener("submit", function (ev) {
    ev.preventDefault();
    ask(input.value);
    input.value = "";
  });
  Array.prototype.forEach.call(document.querySelectorAll(".chip"), function (chip) {
    chip.addEventListener("click", function () { ask(chip.getAttribute("data-q-" + currentLang())); });
  });
})();
