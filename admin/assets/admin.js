(function () {
  "use strict";

  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "";

  /* Staggered reveal */
  document.querySelectorAll(".reveal").forEach((el, i) => el.style.setProperty("--i", Math.min(i, 12)));

  /* Mobile sidebar */
  const body = document.body;
  document.querySelector("[data-open-sidebar]")?.addEventListener("click", () => body.classList.add("side-open"));
  document.querySelector("[data-close-sidebar]")?.addEventListener("click", () => body.classList.remove("side-open"));
  document.addEventListener("keydown", (e) => { if (e.key === "Escape") body.classList.remove("side-open"); });

  /* Flash messages: dismiss + auto-hide success */
  document.querySelectorAll(".flash").forEach((f) => {
    f.querySelector("[data-dismiss-flash]")?.addEventListener("click", () => f.remove());
    if (f.classList.contains("is-success")) setTimeout(() => { f.style.transition = "opacity .4s"; f.style.opacity = "0"; setTimeout(() => f.remove(), 400); }, 5000);
  });

  /* Image preview in upload dropzones */
  document.querySelectorAll("[data-preview]").forEach((zone) => {
    const input = zone.querySelector('input[type="file"]');
    const img = zone.querySelector("img");
    input.addEventListener("change", () => {
      const file = input.files[0];
      if (!file) return;
      img.src = URL.createObjectURL(file);
      img.hidden = false;
      zone.classList.add("has-image");
    });
    ["dragenter", "dragover"].forEach((t) => zone.addEventListener(t, () => zone.classList.add("is-over")));
    ["dragleave", "drop"].forEach((t) => zone.addEventListener(t, () => zone.classList.remove("is-over")));
  });

  /* Fill edit / delete modals from the clicked button */
  const editModal = document.getElementById("editModal");
  editModal?.addEventListener("show.bs.modal", (e) => {
    const b = e.relatedTarget;
    const f = editModal.querySelector("form");
    f.reset();
    f.elements["id"].value = b.dataset.id;
    f.elements["name"].value = b.dataset.name;
    f.elements["visible"].checked = b.dataset.visible === "1";
    editModal.querySelector(".dropzone img").src = b.dataset.image;
  });
  const deleteModal = document.getElementById("deleteModal");
  deleteModal?.addEventListener("show.bs.modal", (e) => {
    const b = e.relatedTarget;
    deleteModal.querySelector('input[name="id"]').value = b.dataset.id;
    deleteModal.querySelector("[data-name]").textContent = b.dataset.name;
  });
  document.getElementById("addModal")?.addEventListener("shown.bs.modal", () => document.getElementById("addName")?.focus());

  /* ---- Users & permissions ---- */
  // Role "Super admin" hides the permission list (they get everything).
  document.querySelectorAll("[data-access-form]").forEach((form) => {
    const pick = form.querySelector("[data-perm-pick]");
    const sync = () => pick.classList.toggle("is-super", form.querySelector('input[name="role"]:checked')?.value === "super_admin");
    form.querySelectorAll('input[name="role"]').forEach((r) => r.addEventListener("change", sync));
    form.addEventListener("submit", (e) => {
      const isSuper = form.querySelector('input[name="role"]:checked')?.value === "super_admin";
      if (!isSuper && !form.querySelector('input[name="permissions[]"]:checked')) {
        e.preventDefault();
        e.stopImmediatePropagation();
        const first = pick.querySelector('input[name="permissions[]"]');
        first.setCustomValidity("Choose at least one permission, or make this person a Super admin.");
        first.reportValidity();
      }
    });
    form.addEventListener("change", (e) => {
      if (e.target.name === "permissions[]" || e.target.name === "role") {
        form.querySelectorAll('input[name="permissions[]"]').forEach((cb) => cb.setCustomValidity(""));
      }
    });
    sync();
  });

  // Strong random password for new accounts / resets.
  document.querySelectorAll("[data-generate]").forEach((btn) =>
    btn.addEventListener("click", () => {
      const chars = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%*?";
      const buf = new Uint32Array(14);
      crypto.getRandomValues(buf);
      const input = document.querySelector(btn.dataset.generate);
      input.value = [...buf].map((n) => chars[n % chars.length]).join("");
      input.type = "text";
      input.select();
    })
  );

  const editUser = document.getElementById("editUser");
  editUser?.addEventListener("show.bs.modal", (e) => {
    const u = JSON.parse(e.relatedTarget.dataset.user);
    const f = editUser.querySelector("form");
    f.reset();
    f.elements["id"].value = u.id;
    f.elements["name"].value = u.name;
    f.elements["email"].value = u.email;
    f.querySelector(`input[name="role"][value="${u.role}"]`).checked = true;
    f.querySelectorAll('input[name="permissions[]"]').forEach((cb) => (cb.checked = u.permissions.includes(cb.value)));
    f.elements["active"].checked = u.active;
    // You can't demote or deactivate yourself.
    f.querySelector('input[name="role"][value="admin"]').disabled = u.me;
    f.elements["active"].disabled = u.me;
    if (u.me) f.elements["active"].checked = true;
    editUser.querySelector(".self-note").hidden = !u.me;
    f.querySelector('input[name="role"]').dispatchEvent(new Event("change"));
  });
  // Disabled checkboxes aren't submitted; keep "active" on for your own account.
  editUser?.querySelector("form").addEventListener("submit", (e) => {
    const f = e.target;
    if (f.elements["active"].disabled) {
      const h = document.createElement("input");
      h.type = "hidden"; h.name = "active"; h.value = "1";
      f.append(h);
    }
  });

  ["resetUser", "deleteUser"].forEach((id) => {
    const m = document.getElementById(id);
    m?.addEventListener("show.bs.modal", (e) => {
      m.querySelector('input[name="id"]').value = e.relatedTarget.dataset.id;
      m.querySelector("[data-name]").textContent = e.relatedTarget.dataset.name;
      const pw = m.querySelector('input[name="password"]');
      if (pw) pw.value = "";
    });
  });

  /* ---- Drag-and-drop sorting (logos + stats) ---- */
  function sortable(list, itemSel, onChange) {
    let dragged = null;
    list.addEventListener("dragstart", (e) => {
      dragged = e.target.closest(itemSel);
      if (!dragged) return;
      dragged.classList.add("dragging");
      e.dataTransfer.effectAllowed = "move";
      e.dataTransfer.setData("text/plain", "");
    });
    list.addEventListener("dragend", () => {
      if (!dragged) return;
      dragged.classList.remove("dragging");
      list.querySelectorAll(".drag-over").forEach((n) => n.classList.remove("drag-over"));
      dragged = null;
      onChange();
    });
    list.addEventListener("dragover", (e) => {
      if (!dragged) return;
      e.preventDefault();
      const over = e.target.closest(itemSel);
      if (!over || over === dragged) return;
      const r = over.getBoundingClientRect();
      const horizontal = getComputedStyle(list).display === "grid" && r.width < list.clientWidth * 0.6;
      const after = horizontal ? e.clientX > r.left + r.width / 2 : e.clientY > r.top + r.height / 2;
      over.parentNode.insertBefore(dragged, after ? over.nextSibling : over);
    });
  }

  /* Logos */
  const grid = document.getElementById("logoGrid");
  if (grid) {
    const status = document.getElementById("orderStatus");
    let timer;
    const renumber = () => {
      const cards = [...grid.children];
      cards.forEach((c, i) => {
        c.querySelector(".logo-pos").textContent = i + 1;
        c.querySelector('[data-move="-1"]').disabled = i === 0;
        c.querySelector('[data-move="1"]').disabled = i === cards.length - 1;
      });
    };
    const save = () => {
      renumber();
      clearTimeout(timer);
      status.className = "save-hint";
      status.textContent = "Saving order…";
      timer = setTimeout(async () => {
        const fd = new FormData();
        fd.append("_csrf", csrf);
        [...grid.children].forEach((c) => fd.append("ids[]", c.dataset.id));
        try {
          const res = await fetch(grid.dataset.reorderUrl, { method: "POST", body: fd, headers: { "X-CSRF-Token": csrf } });
          const data = await res.json();
          if (!data.ok) throw new Error();
          status.textContent = "✓ Order saved — the website now shows logos in this order.";
        } catch (_) {
          status.className = "save-hint is-error";
          status.textContent = "Couldn't save the order. Refresh the page and try again.";
        }
      }, 350);
    };
    sortable(grid, ".logo-card", save);
    grid.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-move]");
      if (!btn) return;
      const card = btn.closest(".logo-card");
      if (btn.dataset.move === "-1" && card.previousElementSibling) grid.insertBefore(card, card.previousElementSibling);
      if (btn.dataset.move === "1" && card.nextElementSibling) grid.insertBefore(card.nextElementSibling, card);
      save();
      card.querySelector(`[data-move="${btn.dataset.move}"]`)?.focus();
    });
    renumber();
  }

  /* Stats editor */
  const rows = document.getElementById("statsRows");
  if (rows) {
    const preview = document.getElementById("statsPreview");
    const addBtn = document.getElementById("addStat");
    const tpl = document.getElementById("statRowTpl");
    const fmt = (v) => (parseInt(String(v).replace(/\D/g, ""), 10) || 0).toLocaleString("en-US");
    const draw = () => {
      preview.innerHTML = "";
      [...rows.children].forEach((r) => {
        const label = r.querySelector('[name="label[]"]').value || "Label";
        const value = r.querySelector('[name="value[]"]').value;
        const suffix = r.querySelector('[name="suffix[]"]').value;
        const d = document.createElement("div");
        const s = document.createElement("strong");
        s.textContent = fmt(value) + suffix;
        const l = document.createElement("span");
        l.textContent = label;
        d.append(s, l);
        preview.append(d);
      });
      addBtn.disabled = rows.children.length >= 6;
    };
    rows.addEventListener("input", draw);
    rows.addEventListener("change", draw);
    rows.addEventListener("click", (e) => {
      if (e.target.closest("[data-remove-row]")) {
        e.target.closest(".stat-row").remove();
        draw();
      }
    });
    addBtn.addEventListener("click", () => {
      rows.append(tpl.content.cloneNode(true));
      rows.lastElementChild.querySelector("input:not([type=hidden])").focus();
      draw();
    });
    sortable(rows, ".stat-row", draw);
    draw();
  }

  /* Prevent double submits */
  document.querySelectorAll("form").forEach((f) =>
    f.addEventListener("submit", () => {
      setTimeout(() => f.querySelectorAll('button[type="submit"], button:not([type])').forEach((b) => (b.disabled = true)), 0);
    })
  );
  // the confirm-modal submit button lives outside the reply form
  document.querySelector('button[form="replyForm"]')?.addEventListener("click", (e) => {
    const form = document.getElementById("replyForm");
    if (!form.reportValidity()) { e.preventDefault(); bootstrap.Modal.getInstance(document.getElementById("confirmReply"))?.hide(); }
  });
})();
