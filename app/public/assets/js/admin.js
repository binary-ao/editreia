/* EDITREIA — JavaScript do painel administrativo (sem dependências além do Bootstrap). */
(function () {
  "use strict";

  var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

  /* Notificações rápidas -------------------------------------------------- */
  function toast(message, type) {
    var wrap = $("#a-toasts");
    var el = document.createElement("div");
    el.className = "toast align-items-center text-bg-" + (type || "success") + " border-0 show mb-2";
    el.setAttribute("role", "status");
    el.innerHTML = '<div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close btn-close-white me-2 m-auto" aria-label="Fechar"></button></div>';
    el.querySelector(".toast-body").textContent = message;
    el.querySelector("button").addEventListener("click", function () { el.remove(); });
    wrap.appendChild(el);
    setTimeout(function () { el.remove(); }, 4000);
  }
  window.adminToast = toast;

  /* Sidebar em ecrãs pequenos -------------------------------------------- */
  $$("[data-nav-toggle]").forEach(function (btn) {
    btn.addEventListener("click", function () { document.body.classList.toggle("a-nav-open"); });
  });

  /* Confirmação antes de operações destrutivas ---------------------------- */
  var confirmModalEl = $("#a-confirm");
  var confirmModal = confirmModalEl ? new bootstrap.Modal(confirmModalEl) : null;
  var pendingForm = null;
  document.addEventListener("submit", function (e) {
    var form = e.target;
    if (form.matches("[data-confirm]") && !form.dataset.confirmed && confirmModal) {
      e.preventDefault();
      pendingForm = form;
      $("#a-confirm-text").textContent = form.dataset.confirm;
      $("#a-confirm-ok").textContent = form.dataset.confirmButton || "Confirmar";
      confirmModal.show();
      return;
    }
    // Evitar submissões repetidas (depois de os dados do botão clicado serem enviados).
    if (!e.defaultPrevented && !form.matches("[data-no-lock]")) {
      setTimeout(function () {
        $$("button[type=submit]", form).forEach(function (b) { b.disabled = true; });
      }, 0);
    }
  });
  if (confirmModalEl) {
    $("#a-confirm-ok").addEventListener("click", function () {
      if (pendingForm) { pendingForm.dataset.confirmed = "1"; confirmModal.hide(); pendingForm.requestSubmit ? pendingForm.requestSubmit() : pendingForm.submit(); }
    });
  }

  /* Contadores de caracteres --------------------------------------------- */
  $$("[data-counter]").forEach(function (input) {
    var max = parseInt(input.getAttribute("maxlength") || input.dataset.counter, 10);
    var label = document.querySelector('label[for="' + input.id + '"]');
    if (!label || !max) { return; }
    var span = document.createElement("span");
    span.className = "a-counter";
    label.appendChild(span);
    var update = function () {
      span.textContent = input.value.length + "/" + max;
      span.classList.toggle("over", input.value.length > max * 0.95);
    };
    input.addEventListener("input", update);
    update();
  });

  /* Slug automático ------------------------------------------------------ */
  function slugify(text) {
    return text.toString().normalize("NFD").replace(/[̀-ͯ]/g, "").toLowerCase()
      .replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "").substring(0, 180);
  }
  $$("[data-slug-from]").forEach(function (slug) {
    var source = document.getElementById(slug.dataset.slugFrom);
    if (!source) { return; }
    var touched = slug.value !== "";
    slug.addEventListener("input", function () { touched = slug.value !== ""; });
    source.addEventListener("input", function () { if (!touched) { slug.placeholder = slugify(source.value); } });
    if (!touched && source.value) { slug.placeholder = slugify(source.value); }
  });

  /* Pré-visualização SEO ------------------------------------------------- */
  $$("[data-seo-preview]").forEach(function (box) {
    var t = document.getElementById(box.dataset.titleField), d = document.getElementById(box.dataset.descField);
    var ft = document.getElementById(box.dataset.fallbackTitle), fd = document.getElementById(box.dataset.fallbackDesc);
    var suffix = box.dataset.suffix || "";
    var update = function () {
      $(".a-seo-preview__title", box).textContent = ((t && t.value) || (ft && ft.value) || "Título da página") + suffix;
      $(".a-seo-preview__desc", box).textContent = ((d && d.value) || (fd && fd.value) || "A descrição aparece aqui.").substring(0, 160);
    };
    [t, d, ft, fd].forEach(function (el) { if (el) { el.addEventListener("input", update); } });
    update();
  });

  /* Pré-visualização de ficheiros a carregar ------------------------------ */
  $$("input[type=file][data-preview]").forEach(function (input) {
    var target = document.getElementById(input.dataset.preview);
    input.addEventListener("change", function () {
      target.innerHTML = "";
      Array.prototype.forEach.call(input.files, function (file) {
        if (!/^image\//.test(file.type)) { return; }
        var img = document.createElement("img");
        img.alt = file.name;
        img.src = URL.createObjectURL(file);
        target.appendChild(img);
      });
    });
  });
  $$(".a-dropzone").forEach(function (zone) {
    var input = $("input[type=file]", zone);
    ["dragenter", "dragover"].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add("is-over"); }); });
    ["dragleave", "drop"].forEach(function (ev) { zone.addEventListener(ev, function () { zone.classList.remove("is-over"); }); });
    zone.addEventListener("drop", function (e) {
      e.preventDefault();
      if (input && e.dataTransfer.files.length) { input.files = e.dataTransfer.files; input.dispatchEvent(new Event("change")); }
    });
  });

  /* Editor de texto rico (HTML sanitizado no servidor) --------------------- */
  $$(".a-editor").forEach(function (editor) {
    var area = $(".a-editor__area", editor);
    var field = $("textarea", editor);
    var sync = function () { field.value = area.innerHTML.trim() === "<br>" ? "" : area.innerHTML; };
    area.addEventListener("input", sync);
    area.addEventListener("paste", function (e) {
      // Colar apenas texto simples evita estilos e HTML externo.
      e.preventDefault();
      var text = (e.clipboardData || window.clipboardData).getData("text/plain");
      document.execCommand("insertText", false, text);
    });
    $$("[data-cmd]", editor).forEach(function (btn) {
      btn.addEventListener("click", function () {
        area.focus();
        var cmd = btn.dataset.cmd, val = btn.dataset.value || null;
        if (cmd === "createLink") {
          val = prompt("Endereço da ligação (https://… ou /pagina):", "https://");
          if (!val) { return; }
        }
        document.execCommand(cmd, false, val);
        sync();
      });
    });
    editor.closest("form").addEventListener("submit", sync);
  });

  /* Selector de imagens (biblioteca de media) ---------------------------- */
  var pickerEl = $("#a-media-picker");
  var picker = pickerEl ? new bootstrap.Modal(pickerEl) : null;
  var activeField = null;

  function loadPicker(url) {
    var body = $("#a-media-picker-body");
    body.innerHTML = '<div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm me-2"></div>A carregar…</div>';
    fetch(url, { headers: { "X-Requested-With": "XMLHttpRequest" } })
      .then(function (r) { return r.text(); })
      .then(function (html) { body.innerHTML = html; })
      .catch(function () { body.innerHTML = '<div class="alert alert-danger">Não foi possível carregar a biblioteca.</div>'; });
  }

  function setField(field, item) {
    $("input[type=hidden]", field).value = item ? item.id : "";
    var preview = $(".a-media-field__preview", field);
    preview.innerHTML = item
      ? '<img alt="">' : '<div class="a-media-field__empty"><i class="far fa-image"></i>Nenhuma imagem seleccionada</div>';
    if (item) { $("img", preview).src = item.thumb; $("img", preview).alt = item.title || ""; }
    var caption = $(".a-media-field__caption", field);
    if (caption) { caption.textContent = item ? (item.title || "") + (item.is_placeholder ? " · ilustrativa" : "") : ""; }
    var clear = $("[data-media-clear]", field);
    if (clear) { clear.classList.toggle("d-none", !item); }
  }

  document.addEventListener("click", function (e) {
    var open = e.target.closest("[data-media-open]");
    if (open && picker) {
      activeField = open.closest(".a-media-field");
      loadPicker(open.dataset.mediaOpen);
      picker.show();
      return;
    }
    var clear = e.target.closest("[data-media-clear]");
    if (clear) { setField(clear.closest(".a-media-field"), null); return; }

    if (!pickerEl || !pickerEl.contains(e.target)) { return; }
    var link = e.target.closest("#a-media-picker-body .pagination a, #a-media-picker-body [data-picker-link]");
    if (link) { e.preventDefault(); loadPicker(link.href); return; }
    var item = e.target.closest("[data-pick]");
    if (item && activeField) {
      setField(activeField, JSON.parse(item.dataset.pick));
      picker.hide();
    }
  });

  document.addEventListener("submit", function (e) {
    var form = e.target;
    if (form.matches("[data-picker-search]")) {
      e.preventDefault();
      loadPicker(form.action + "?" + new URLSearchParams(new FormData(form)).toString());
    }
    if (form.matches("[data-picker-upload]")) {
      e.preventDefault();
      var btn = $("button[type=submit]", form);
      btn.disabled = true;
      fetch(form.action, { method: "POST", body: new FormData(form), headers: { "X-CSRF-TOKEN": csrf, "Accept": "application/json" } })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, json: j }; }); })
        .then(function (res) {
          btn.disabled = false;
          if (!res.ok) {
            var msg = res.json.message || "Erro no carregamento.";
            if (res.json.errors) { msg = Object.values(res.json.errors)[0][0]; }
            toast(msg, "danger");
            return;
          }
          if (activeField && res.json.items.length) { setField(activeField, res.json.items[0]); picker.hide(); toast("Imagem carregada e seleccionada."); }
        })
        .catch(function () { btn.disabled = false; toast("Erro no carregamento.", "danger"); });
    }
  });

  /* Ordenação por arrastar e largar --------------------------------------- */
  $$("[data-sortable-url]").forEach(function (list) {
    var dragged = null;
    $$("[data-id]", list).forEach(function (item) {
      item.setAttribute("draggable", "true");
      item.addEventListener("dragstart", function (e) { dragged = item; item.classList.add("is-dragging"); e.dataTransfer.effectAllowed = "move"; });
      item.addEventListener("dragend", function () {
        item.classList.remove("is-dragging");
        var ids = $$("[data-id]", list).map(function (el) { return el.dataset.id; });
        fetch(list.dataset.sortableUrl, {
          method: "POST",
          headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf, "Accept": "application/json" },
          body: JSON.stringify({ ids: ids })
        }).then(function (r) { toast(r.ok ? "Ordem actualizada." : "Não foi possível guardar a ordem.", r.ok ? "success" : "danger"); });
      });
      item.addEventListener("dragover", function (e) {
        e.preventDefault();
        if (!dragged || dragged === item) { return; }
        var rect = item.getBoundingClientRect();
        var after = list.dataset.sortableAxis === "x"
          ? (e.clientX - rect.left) > rect.width / 2
          : (e.clientY - rect.top) > rect.height / 2;
        item.parentNode.insertBefore(dragged, after ? item.nextSibling : item);
      });
    });
  });

  /* Mostrar/ocultar campos dependentes ------------------------------------ */
  $$("[data-toggle-target]").forEach(function (ctrl) {
    var target = document.getElementById(ctrl.dataset.toggleTarget);
    var update = function () { target.classList.toggle("d-none", !ctrl.checked); };
    ctrl.addEventListener("change", update);
    update();
  });
})();
