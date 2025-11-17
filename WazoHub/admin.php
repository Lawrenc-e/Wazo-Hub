<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin Dashboard | Wazo Hub</title>
    <style>
      /* Reset & base */
      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: "Poppins", sans-serif;
      }
      html,
      body {
        height: 100%;
      }
      body {
        background: #0b1628;
        color: #fff;
        min-height: 100vh;
        display: flex;
        align-items: stretch;
        overflow: auto;
      }

      /* Layout */
      .container {
        display: flex;
        flex: 1;
        max-width: 1400px;
        margin: 28px auto;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.6);
      }
      .sidebar {
        width: 260px;
        background: linear-gradient(180deg, #003366, #004c99);
        padding: 28px 18px;
        display: flex;
        flex-direction: column;
        gap: 18px;
      }
      .brand {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .logo {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background: linear-gradient(180deg, #00bfff, #0077b3);
        display: grid;
        place-items: center;
        font-weight: 700;
        color: #042033;
      }
      .brand h2 {
        font-size: 18px;
        color: #e6f7ff;
      }
      nav {
        margin-top: 6px;
        display: flex;
        flex-direction: column;
        gap: 6px;
      }
      nav a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 10px;
        color: rgba(230, 247, 255, 0.88);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.18s;
      }
      nav a .ico {
        width: 26px;
        text-align: center;
      }
      nav a:hover,
      nav a.active {
        background: rgba(255, 255, 255, 0.06);
        transform: translateX(4px);
        color: #fff;
      }

      /* main area */
      main {
        flex: 1;
        background: linear-gradient(180deg, #102544, #0f2b46);
        padding: 26px;
        overflow: auto;
      }
      header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
      }
      .hdr-left {
        display: flex;
        flex-direction: column;
      }
      .welcome {
        font-size: 18px;
        color: #dff6ff;
        font-weight: 600;
      }
      .muted {
        color: rgba(255, 255, 255, 0.75);
        font-size: 13px;
      }

      .hdr-right {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .profile {
        display: flex;
        gap: 12px;
        align-items: center;
      }
      .profile img {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.06);
      }

      /* grid */
      .grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 18px;
      }
      .card {
        background: #0b2036;
        border-radius: 12px;
        padding: 18px;
        color: #eaf6ff;
        box-shadow: 0 8px 30px rgba(2, 6, 23, 0.6);
      }
      .col-4 {
        grid-column: span 4;
      }
      .col-8 {
        grid-column: span 8;
      }

      .card h3 {
        margin-bottom: 12px;
        color: #bfefff;
      }
      .stats {
        display: flex;
        gap: 12px;
      }
      .stat {
        background: linear-gradient(
          180deg,
          rgba(255, 255, 255, 0.03),
          rgba(255, 255, 255, 0.01)
        );
        padding: 14px;
        border-radius: 10px;
        flex: 1;
      }
      .stat .num {
        font-size: 20px;
        font-weight: 700;
        color: #00bfff;
      }

      /* tables */
      .table-wrap {
        overflow: auto;
        background: transparent;
        border-radius: 8px;
      }
      table {
        width: 100%;
        border-collapse: collapse;
        background: transparent;
      }
      thead th {
        background: linear-gradient(180deg, #062a44, #083a57);
        color: #dff6ff;
        padding: 12px 10px;
        text-align: left;
        font-weight: 700;
      }
      tbody td {
        padding: 12px 10px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        color: #d6eefc;
        font-size: 14px;
      }
      .chip {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.03);
        color: #cbeeff;
        font-weight: 600;
      }
      .chip.active {
        background: linear-gradient(90deg, #00b07f22, #00bfff11);
        color: #9ff0d9;
      }
      .chip.inactive {
        background: rgba(255, 0, 0, 0.06);
        color: #ffd1d1;
      }

      .actions button {
        margin-right: 8px;
        padding: 8px 10px;
        border-radius: 8px;
        border: 0;
        cursor: pointer;
        background: linear-gradient(180deg, #00bfff, #0077b3);
        color: #042033;
        font-weight: 700;
      }
      .actions .ghost {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.06);
        color: #dff6ff;
      }

      /* controls */
      .controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        gap: 12px;
      }
      .controls .left {
        display: flex;
        gap: 8px;
      }
      .btn {
        padding: 10px 14px;
        border-radius: 10px;
        border: 0;
        background: linear-gradient(180deg, #00bfff, #0077b3);
        color: #021827;
        cursor: pointer;
        font-weight: 700;
      }
      .btn.ghost {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.06);
        color: #dff6ff;
      }

      /* modal */
      .backdrop {
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.6);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 90;
        padding: 20px;
      }
      .modal {
        width: 100%;
        max-width: 720px;
        background: #071428;
        border-radius: 12px;
        padding: 20px;
        color: #dff6ff;
        box-shadow: 0 18px 60px rgba(2, 6, 23, 0.75);
      }
      .modal header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
      }
      .modal .row {
        display: flex;
        gap: 12px;
      }
      .modal .col {
        flex: 1;
      }
      input[type="text"],
      input[type="email"],
      select {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.06);
        background: rgba(255, 255, 255, 0.02);
        color: #eaf6ff;
      }
      label {
        display: block;
        margin-bottom: 6px;
        color: #cfeeff;
        font-weight: 600;
      }

      /* responsive */
      @media (max-width: 900px) {
        .sidebar {
          width: 72px;
          padding: 18px;
        }
        .brand h2 {
          display: none;
        }
        nav a .text {
          display: none;
        }
        main {
          padding: 18px;
        }
        .grid {
          grid-template-columns: repeat(6, 1fr);
        }
        .col-8 {
          grid-column: span 6;
        }
        .col-4 {
          grid-column: span 6;
        }
      }
      @media (max-width: 600px) {
        .container {
          flex-direction: column;
          margin: 16px;
        }
        .sidebar {
          display: none;
        }
        main {
          margin: 0;
          padding: 16px;
        }
      }

      /* small helpers */
      .muted-sm {
        color: rgba(255, 255, 255, 0.7);
        font-size: 13px;
      }
    </style>
  </head>
  <body>
    <div class="container" role="application">
      <!-- Sidebar -->
      <aside class="sidebar" aria-label="Sidebar">
        <div class="brand">
          <div class="logo">W</div>
          <h2>Wazo Hub</h2>
        </div>

        <nav>
          <a href="#" class="active" data-target="dashboard"
            ><span class="ico">🏠</span> <span class="text">Dashboard</span></a
          >
          <a href="#" data-target="users"
            ><span class="ico">👥</span>
            <span class="text">User Management</span></a
          >
          <a href="#" data-target="categories"
            ><span class="ico">📂</span>
            <span class="text">Project Categories</span></a
          >
          <a href="index.html" style="margin-top: 12px"
            ><span class="ico">↩️</span>
            <span class="text">Back to Portal</span></a
          >
          <a href="#" style="margin-top: auto"
            ><span class="ico">🚪</span> <span class="text">Logout</span></a
          >
        </nav>
      </aside>

      <!-- Main -->
      <main>
        <header>
          <div class="hdr-left">
            <div class="welcome">Hello, Admin</div>
            <div class="muted">
              Manage users, categories and platform activity
            </div>
          </div>
          <div class="hdr-right">
            <div class="profile">
              <img
                src="https://marketplace.canva.com/EAGrsRDz7eU/1/0/1600w/canva-blue-and-white-modern-professional-headshot-linkedin-profile-picture-cuKRFtHJRG0.jpg"
                alt="Admin"
              />
              <div style="text-align: right">
                <div style="font-weight: 700">Admin Name</div>
                <div class="muted-sm">Administrator</div>
              </div>
            </div>
          </div>
        </header>

        <section class="grid" id="dashboardSection">
          <!-- Quick stats -->
          <div class="card col-4">
            <h3>Quick Stats</h3>
            <div class="stats" style="margin-top: 12px">
              <div class="stat">
                <div class="muted-sm">Total Users</div>
                <div class="num" id="totalUsers">--</div>
              </div>
              <div class="stat">
                <div class="muted-sm">Categories</div>
                <div class="num" id="totalCats">--</div>
              </div>
            </div>
          </div>

          <!-- User Management -->
          <div class="card col-8" id="usersSection">
            <h3>User Management</h3>

            <div class="controls" style="margin-top: 10px">
              <div class="left">
                <button class="btn" id="openAddUser">+ New User</button>
                <button class="btn ghost" id="refreshUsers">Refresh</button>
              </div>
              <div class="right muted-sm">
                Edit or deactivate users from the table below
              </div>
            </div>

            <div class="table-wrap" style="margin-top: 6px">
              <table id="usersTable" aria-describedby="User Management">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <!-- Project Categories -->
          <div class="card col-8" id="catsSection" style="margin-top: 12px">
            <h3>Project Categories</h3>

            <div class="controls" style="margin-top: 10px">
              <div class="left">
                <button class="btn" id="openAddCategory">+ New Category</button>
                <button class="btn ghost" id="refreshCats">Refresh</button>
              </div>
              <div class="right muted-sm">
                Add or remove categories students can choose when creating
                projects
              </div>
            </div>

            <div class="table-wrap" style="margin-top: 6px">
              <table id="catsTable">
                <thead>
                  <tr>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </section>
      </main>
    </div>

    <!-- Modal backdrop -->
    <div class="backdrop" id="backdrop" aria-hidden="true">
      <div
        class="modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
      >
        <header>
          <h3 id="modalTitle">Modal</h3>
          <div><button class="btn ghost" id="modalClose">Close</button></div>
        </header>
        <div id="modalBody"><!-- injected --></div>
      </div>
    </div>

    <script>
      /* ---------- Dummy data ---------- */
      let users = [
        {
          id: 1,
          name: "Alice Mwangi",
          email: "alice@example.com",
          role: "student",
          active: true
        },
        {
          id: 2,
          name: "Dr. John K",
          email: "johnk@example.com",
          role: "mentor",
          active: true
        },
        {
          id: 3,
          name: "Samuel Admin",
          email: "samadmin@example.com",
          role: "admin",
          active: true
        },
        {
          id: 4,
          name: "Old User",
          email: "olduser@example.com",
          role: "student",
          active: false
        }
      ];
      let categories = [
        {
          id: 1,
          name: "Web Development",
          desc: "Projects related to web apps"
        },
        { id: 2, name: "Data Science", desc: "Analytics & ML projects" },
        { id: 3, name: "IoT", desc: "Hardware + firmware projects" }
      ];

      /* ---------- Helpers ---------- */
      const $ = (s) => document.querySelector(s);
      const $$ = (s) => document.querySelectorAll(s);
      const backdrop = $("#backdrop");
      const modalTitle = $("#modalTitle");
      const modalBody = $("#modalBody");

      function openModal(title, html) {
        modalTitle.textContent = title;
        modalBody.innerHTML = html;
        backdrop.style.display = "flex";
        // attach submit handler if form exists
        setTimeout(() => {
          const f = modalBody.querySelector("form");
          if (f) f.addEventListener("submit", handleModalSubmit);
        }, 30);
      }
      function closeModal() {
        backdrop.style.display = "none";
        modalBody.innerHTML = "";
      }
      $("#modalClose").addEventListener("click", closeModal);
      backdrop.addEventListener("click", (e) => {
        if (e.target === backdrop) closeModal();
      });

      /* ---------- Render ---------- */
      function renderStats() {
        $("#totalUsers").textContent = users.length;
        $("#totalCats").textContent = categories.length;
      }

      function renderUsers() {
        const tbody = document.querySelector("#usersTable tbody");
        tbody.innerHTML = "";
        users.forEach((u) => {
          const tr = document.createElement("tr");
          tr.innerHTML = `
          <td>${u.name}</td>
          <td>${u.email}</td>
          <td>${u.role}</td>
          <td><span class="chip ${u.active ? "active" : "inactive"}">${
            u.active ? "Active" : "Inactive"
          }</span></td>
          <td class="actions">
            <button class="ghost" data-edit="${u.id}">Edit</button>
            <button data-toggle="${u.id}">${
            u.active ? "Deactivate" : "Activate"
          }</button>
          </td>
        `;
          tbody.appendChild(tr);
        });
        // bind actions
        $$("[data-edit]").forEach((b) =>
          b.addEventListener("click", (e) =>
            editUser(Number(e.currentTarget.getAttribute("data-edit")))
          )
        );
        $$("[data-toggle]").forEach((b) =>
          b.addEventListener("click", (e) =>
            toggleUser(Number(e.currentTarget.getAttribute("data-toggle")))
          )
        );
      }

      function renderCategories() {
        const tbody = document.querySelector("#catsTable tbody");
        tbody.innerHTML = "";
        categories.forEach((c) => {
          const tr = document.createElement("tr");
          tr.innerHTML = `<td>${c.name}</td><td>${c.desc}</td><td class="actions"><button class="ghost" data-edit-cat="${c.id}">Edit</button> <button data-del-cat="${c.id}">Delete</button></td>`;
          tbody.appendChild(tr);
        });
        $$("[data-edit-cat]").forEach((b) =>
          b.addEventListener("click", (e) =>
            editCategory(Number(e.currentTarget.getAttribute("data-edit-cat")))
          )
        );
        $$("[data-del-cat]").forEach((b) =>
          b.addEventListener("click", (e) =>
            deleteCategory(Number(e.currentTarget.getAttribute("data-del-cat")))
          )
        );
      }

      /* ---------- Actions ---------- */
      function editUser(id) {
        const u = users.find((x) => x.id === id);
        openModal(
          "Edit User",
          `
        <form>
          <div class="row">
            <div class="col"><label>Full name</label><input name="name" type="text" value="${
              u.name
            }" required /></div>
            <div class="col"><label>Email</label><input name="email" type="email" value="${
              u.email
            }" required /></div>
          </div>
          <div class="row" style="margin-top:12px">
            <div class="col"><label>Role</label>
              <select name="role">
                <option value="student" ${
                  u.role === "student" ? "selected" : ""
                }>Student</option>
                <option value="mentor" ${
                  u.role === "mentor" ? "selected" : ""
                }>Mentor</option>
                <option value="admin" ${
                  u.role === "admin" ? "selected" : ""
                }>Admin</option>
              </select>
            </div>
            <div class="col"><label>Status</label>
              <select name="active">
                <option value="1" ${u.active ? "selected" : ""}>Active</option>
                <option value="0" ${
                  !u.active ? "selected" : ""
                }>Inactive</option>
              </select>
            </div>
          </div>
          <input type="hidden" name="id" value="${u.id}" />
          <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px">
            <button type="button" class="btn ghost" id="cancelEdit">Cancel</button>
            <button class="btn" type="submit">Save Changes</button>
          </div>
        </form>
      `
        );
        setTimeout(
          () => $("#cancelEdit").addEventListener("click", closeModal),
          30
        );
      }

      function toggleUser(id) {
        const idx = users.findIndex((u) => u.id === id);
        if (idx > -1) {
          users[idx].active = !users[idx].active;
          renderUsers();
          renderStats();
        }
      }

      function deleteCategory(id) {
        if (confirm("Delete this category?")) {
          categories = categories.filter((c) => c.id !== id);
          renderCategories();
          renderStats();
        }
      }

      function editCategory(id) {
        const c = categories.find((x) => x.id === id);
        openModal(
          "Edit Category",
          `
        <form>
          <div class="row">
            <div class="col"><label>Category</label><input name="name" type="text" value="${c.name}" required /></div>
            <div class="col"><label>Description</label><input name="desc" type="text" value="${c.desc}" /></div>
          </div>
          <input type="hidden" name="id" value="${c.id}" />
          <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px">
            <button type="button" class="btn ghost" id="cancelCat">Cancel</button>
            <button class="btn" type="submit">Save</button>
          </div>
        </form>
      `
        );
        setTimeout(
          () => $("#cancelCat").addEventListener("click", closeModal),
          30
        );
      }

      /* modal submit handler (generic) */
      function handleModalSubmit(e) {
        e.preventDefault();
        const form = e.target;
        const data = new FormData(form);
        const title = modalTitle.textContent.toLowerCase();

        if (title.includes("edit user")) {
          const id = Number(data.get("id"));
          const u = users.find((x) => x.id === id);
          u.name = data.get("name");
          u.email = data.get("email");
          u.role = data.get("role");
          u.active = data.get("active") === "1";
          closeModal();
          renderUsers();
          renderStats();
        } else if (title.includes("add user") || title.includes("new user")) {
          const newUser = {
            id: Date.now(),
            name: data.get("name"),
            email: data.get("email"),
            role: data.get("role"),
            active: true
          };
          users.push(newUser);
          closeModal();
          renderUsers();
          renderStats();
        } else if (title.includes("add category")) {
          const newCat = {
            id: Date.now(),
            name: data.get("name"),
            desc: data.get("desc")
          };
          categories.push(newCat);
          closeModal();
          renderCategories();
          renderStats();
        } else if (title.includes("edit category")) {
          const id = Number(data.get("id"));
          const c = categories.find((x) => x.id === id);
          c.name = data.get("name");
          c.desc = data.get("desc");
          closeModal();
          renderCategories();
          renderStats();
        }
      }

      /* ---------- Open add modals ---------- */
      $("#openAddUser").addEventListener("click", () =>
        openModal(
          "Add User",
          `
      <form>
        <div class="row">
          <div class="col"><label>Full Name</label><input name="name" type="text" placeholder="Jane Doe" required /></div>
          <div class="col"><label>Email</label><input name="email" type="email" placeholder="you@example.com" required /></div>
        </div>
        <div class="row" style="margin-top:12px">
          <div class="col"><label>Role</label>
            <select name="role">
              <option value="student">Student</option>
              <option value="mentor">Mentor</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="col"><label>Password (temp)</label><input name="password" type="text" placeholder="temp password" /></div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px">
          <button type="button" class="btn ghost" id="cancelAdd">Cancel</button>
          <button class="btn" type="submit">Create User</button>
        </div>
      </form>
    `
        )
      );
      setTimeout(() => {
        document.addEventListener("click", (e) => {
          if (e.target && e.target.id === "cancelAdd") closeModal();
        });
      }, 20);

      $("#openAddCategory").addEventListener("click", () =>
        openModal(
          "Add Category",
          `
      <form>
        <div class="row">
          <div class="col"><label>Category Name</label><input name="name" type="text" placeholder="Mobile Apps" required /></div>
          <div class="col"><label>Description</label><input name="desc" type="text" placeholder="Short description" /></div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px">
          <button type="button" class="btn ghost" id="cancelCatAdd">Cancel</button>
          <button class="btn" type="submit">Add Category</button>
        </div>
      </form>
    `
        )
      );
      setTimeout(() => {
        document.addEventListener("click", (e) => {
          if (e.target && e.target.id === "cancelCatAdd") closeModal();
        });
      }, 20);

      /* ---------- Navigation: show sections (reuse existing structure) ---------- */
      document.querySelectorAll(".sidebar nav a[data-target]").forEach((a) => {
        a.addEventListener("click", (e) => {
          e.preventDefault();
          document
            .querySelectorAll(".sidebar nav a")
            .forEach((x) => x.classList.remove("active"));
          a.classList.add("active");
          // show/hide sections
          const t = a.getAttribute("data-target");
          if (t === "dashboard") {
            document.getElementById("usersSection").style.display = "block";
            document.getElementById("catsSection").style.display = "block";
          } else if (t === "users") {
            document.getElementById("usersSection").style.display = "block";
            document.getElementById("catsSection").style.display = "none";
          } else if (t === "categories") {
            document.getElementById("usersSection").style.display = "none";
            document.getElementById("catsSection").style.display = "block";
          }
          window.scrollTo({ top: 0, behavior: "smooth" });
        });
      });

      /* refresh buttons */
      $("#refreshUsers").addEventListener("click", () => {
        renderUsers();
        renderStats();
      });
      $("#refreshCats").addEventListener("click", () => {
        renderCategories();
        renderStats();
      });

      /* init */
      renderUsers();
      renderCategories();
      renderStats();
    </script>
  </body>
</html>
