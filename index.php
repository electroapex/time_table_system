<?php include_once 'src/partials/header.php'; ?>
<!-- Navigation Drawer -->
<aside class="nav-drawer" id="nav-drawer">
    <div class="nav-brand">
        <div class="nav-logo">
            <img
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuB8sPl5hNh7GuMBkLoiW16eGbM_sDFTTAOOESzHYxCTPszFzITqb-HMv3IecdzPCkMeAe7_4cCHu6KTxH22rRmfgmvhG_3BxPPxnwdJMcRIjgyEbnAQRhjA3knTYAS_nalWI2sBIpQGVCU-DxE3EJA8Ojgu1NNOz_4X4tIEGxobAgnl9X8G9yhuAwIkqLyDXLPagqewulEF9SvFi9l1CPGkCttsdRii4ruSOgROHJ23fzmqXcdJjJMPE8ICGvaOU03DbsKWyp8dHHE"
                    alt="A refined, modern university emblem"
            />
        </div>
        <h1>Academic Admin</h1>
        <p>Premier University</p>
    </div>

    <nav>
        <ul class="nav-list">
            <li>
                <a href="#" class="active"
                ><span class="material-symbols-outlined">dashboard</span
                    ><span>Dashboard</span></a
                >
            </li>
            <li>
                <a href="#"
                ><span class="material-symbols-outlined">calendar_view_week</span
                    ><span>Timetable</span></a
                >
            </li>
            <li>
                <a href="#"
                ><span class="material-symbols-outlined">person_book</span
                    ><span>Teachers</span></a
                >
            </li>
            <li>
                <a href="#"
                ><span class="material-symbols-outlined">book_5</span
                    ><span>Subjects</span></a
                >
            </li>
            <li>
                <a href="#"
                ><span class="material-symbols-outlined">meeting_room</span
                    ><span>Classrooms</span></a
                >
            </li>
            <li>
                <a href="#"
                ><span class="material-symbols-outlined">corporate_fare</span
                    ><span>Departments</span></a
                >
            </li>
            <li>
                <a href="#"
                ><span class="material-symbols-outlined">group</span
                    ><span>Students</span></a
                >
            </li>
            <li>
                <a href="#"
                ><span class="material-symbols-outlined">calendar_month</span
                    ><span>Calendar</span></a
                >
            </li>
            <li>
                <a href="#" class="settings"
                ><span class="material-symbols-outlined">settings</span
                    ><span>Settings</span></a
                >
            </li>
        </ul>
    </nav>
</aside>

<!-- Main Content -->
<main class="main">
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" id="menu-toggle">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <h2>Academic Portal</h2>
        </div>
        <div class="topbar-right">
            <div class="search-box">
                <span class="material-symbols-outlined">search</span>
                <input type="text" placeholder="Quick search..."/>
            </div>
            <div class="topbar-actions">
                <button class="icon-btn">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="dot"></span>
                </button>
                <div class="avatar">
                    <img
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCogzdqoPd0c3U2XVluAIkNP1BKgEOcCBbTTBYJB6L5Umw1Al2I_TWSOZoxb10Zq2yhXE6Jo4Qu_giu9wnOCTBqH0zC4mbkUhOR0Yd5Tef4D9cGBm4JUtHh05VloCvZY-2oIVuGNj3yWhu83-mI3iJUkpoj5P8lgZX_MTFMRyCyqLcy9UlwewV8OKHG6fTY2V7ArcAIBDHm00lxyEVtEz11oYrb3UGpspvnvg3O1IlPzD1o3GMgk2woUTYzzTRLeHN0i0jmzovCqk4"
                            alt="Administrator headshot"
                    />
                </div>
            </div>
        </div>
    </header>

    <div class="page-content animate-fade-in no-scrollbar">
        <section class="greeting stagger-1">
            <div>
                <h3>Welcome back, Admin</h3>
                <p>Here's what's happening in the Academic Portal today.</p>
            </div>
            <div class="date-chip">
                <span class="material-symbols-outlined">today</span>
                <span id="current-date">Monday, 14th Oct 2024</span>
            </div>
        </section>

        <section class="stats-grid stagger-2">
            <div class="stat-card glass-card">
                <div class="glow"></div>
                <div class="stat-head">
                    <span>Total Subjects</span>
                    <span class="material-symbols-outlined">auto_stories</span>
                </div>
                <div class="stat-body">
                    <span class="stat-value">48</span>
                    <span class="stat-badge"
                    ><span class="material-symbols-outlined">trending_up</span>
                4%</span
                    >
                </div>
            </div>

            <div class="stat-card glass-card">
                <div class="glow"></div>
                <div class="stat-head">
                    <span>Total Teachers</span>
                    <span class="material-symbols-outlined">group</span>
                </div>
                <div class="stat-body">
                    <span class="stat-value">124</span>
                    <span class="stat-badge"
                    ><span class="material-symbols-outlined">add</span> 2</span
                    >
                </div>
            </div>

            <div class="stat-card glass-card">
                <div class="glow"></div>
                <div class="stat-head">
                    <span>Total Classes</span>
                    <span class="material-symbols-outlined">meeting_room</span>
                </div>
                <div class="stat-body">
                    <span class="stat-value">32</span>
                    <span class="stat-plain">Active Now</span>
                </div>
            </div>

            <div class="stat-card glass-card">
                <div class="glow"></div>
                <div class="stat-head">
                    <span>Today's Lectures</span>
                    <span class="material-symbols-outlined">schedule</span>
                </div>
                <div class="stat-body">
                    <span class="stat-value">12</span>
                    <span class="stat-badge">Live: 3</span>
                </div>
            </div>
        </section>

        <section class="dashboard-area stagger-3">
            <div class="side-col">TODO</div>
            <div class="side-col">
                <div class="panel glass-card">
                    <h4 class="panel-title">Quick Actions</h4>
                    <div class="qa-list">
                        <button class="qa-btn primary">
                  <span class="left"
                  ><span class="material-symbols-outlined">add_circle</span
                      >Add Lecture</span
                  >
                            <span class="material-symbols-outlined chevron"
                            >chevron_right</span
                            >
                        </button>
                        <button class="qa-btn secondary">
                  <span class="left"
                  ><span class="material-symbols-outlined">person_add</span
                      >Add Teacher</span
                  >
                            <span class="material-symbols-outlined chevron"
                            >chevron_right</span
                            >
                        </button>
                        <button class="qa-btn secondary">
                  <span class="left"
                  ><span class="material-symbols-outlined">meeting_room</span
                      >Add Room</span
                  >
                            <span class="material-symbols-outlined chevron"
                            >chevron_right</span
                            >
                        </button>
                    </div>
                </div>

            </div>
        </section>
    </div>

    <button class="fab">
        <span class="material-symbols-outlined">add</span>
    </button>
</main>

</body>
</html>
