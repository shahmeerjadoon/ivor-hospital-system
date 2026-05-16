<?php $cur = basename($_SERVER['PHP_SELF'], '.php'); ?>
<aside class="sb">
    <div class="brand">
        <div class="brand-logo">+</div>
        <div class="brand-text">
            <b>Ivor Paine</b>
            <span>Memorial Hospital</span>
        </div>
    </div>

    <span class="nav-label">Overview</span>
    <nav class="nav">
        <a href="index.php" class="<?= $cur === 'index' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
            <span>Dashboard</span>
        </a>
    </nav>

    <span class="nav-label">Operations</span>
    <nav class="nav">
        <a href="forms.php" class="<?= $cur === 'forms' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/></svg>
            <span>Forms</span>
        </a>
        <a href="data_entry.php" class="<?= $cur === 'data_entry' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Data Entry</span>
        </a>
        <a href="reports.php" class="<?= $cur === 'reports' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            <span>Reports</span>
        </a>
    </nav>

    <span class="nav-label">Records</span>
    <nav class="nav">
        <a href="patient_record.php" class="<?= $cur === 'patient_record' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>Patient Record</span>
        </a>
        <a href="ward_record.php" class="<?= $cur === 'ward_record' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Ward Record</span>
        </a>
        <a href="consultant_record.php" class="<?= $cur === 'consultant_record' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.29 1.51 4.04 3 5.5l7 7Z"/></svg>
            <span>Consultant Record</span>
        </a>
    </nav>

    <div class="sb-bot">
        <div class="usr">
            <div class="usr-av">AB</div>
            <div class="usr-info">
                <b>Admin</b>
                <span>CS204 - SP26</span>
            </div>
        </div>
    </div>
</aside>
