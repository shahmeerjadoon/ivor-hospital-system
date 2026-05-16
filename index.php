<?php
require_once __DIR__ . '/db.php';

$pCnt = qOne($pdo, 'SELECT COUNT(*) FROM PATIENT');
$dCnt = qOne($pdo, 'SELECT COUNT(*) FROM DOCTOR');
$nCnt = qOne($pdo, 'SELECT COUNT(*) FROM NURSE');
$wCnt = qOne($pdo, 'SELECT COUNT(*) FROM WARD');
$cCnt = qOne($pdo, 'SELECT COUNT(*) FROM CARE_UNIT');
$bCnt = qOne($pdo, 'SELECT COUNT(*) FROM BED');

$rec = [];
try {
    $rec = $pdo->query("
        SELECT TOP 6
            p.PNo, p.Patient_Name, p.WName, p.BNo,
            d.Doctor_Name, mh.StartDate, mh.EndDate
        FROM PATIENT p
        LEFT JOIN MedicalHistory mh ON mh.PNo = p.PNo
        LEFT JOIN DOCTOR d ON d.DNo = mh.DNo_Oversees
        ORDER BY mh.StartDate DESC
    ")->fetchAll();
} catch (PDOException $e) { $rec = []; }

$wd = [];
try {
    $wd = $pdo->query("
        SELECT w.WName, s.SName, COUNT(DISTINCT b.BNo) AS Beds, COUNT(DISTINCT p.PNo) AS Pats
        FROM WARD w
        JOIN SPECIALTY s ON s.SName = w.SName
        LEFT JOIN BED b ON b.WName = w.WName
        LEFT JOIN PATIENT p ON p.WName = w.WName
        GROUP BY w.WName, s.SName
        ORDER BY w.WName
    ")->fetchAll();
} catch (PDOException $e) { $wd = []; }

$ttl = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <span class="hero-tag">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
        Live database connection
    </span>
    <h1>Welcome to <span class="grad">Ivor Paine</span><br>Memorial Hospital</h1>
    <p>A unified hospital information system for managing wards, patients, doctors, nurses, and clinical records. Built for CS204 Database Systems &mdash; Spring 2026.</p>
    <div class="hero-cta">
        <a class="btn btn-primary" href="forms.php">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Open Forms
        </a>
        <a class="btn" href="reports.php">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            View Reports
        </a>
    </div>
</section>

<div>
    <div class="section-head" style="margin-bottom:16px">
        <div>
            <h2>Operational overview</h2>
            <p>Real-time counts pulled directly from <code>IvorPaineHospital</code></p>
        </div>
    </div>
    <div class="grid">
        <div class="card stat">
            <div class="stat-head">
                <div class="stat-icon c1">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <span class="stat-trend">+<?= (int)round($pCnt * 0.12) ?>%</span>
            </div>
            <div class="stat-num"><?= $pCnt ?></div>
            <div class="stat-label">Registered Patients</div>
        </div>

        <div class="card stat">
            <div class="stat-head">
                <div class="stat-icon c2">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.29 1.51 4.04 3 5.5l7 7Z"/></svg>
                </div>
                <span class="stat-trend">+<?= (int)round($dCnt * 0.08) ?>%</span>
            </div>
            <div class="stat-num"><?= $dCnt ?></div>
            <div class="stat-label">Active Doctors</div>
        </div>

        <div class="card stat">
            <div class="stat-head">
                <div class="stat-icon c3">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><path d="M12 11v6"/><path d="M9 14h6"/></svg>
                </div>
                <span class="stat-trend">+<?= (int)round($nCnt * 0.05) ?>%</span>
            </div>
            <div class="stat-num"><?= $nCnt ?></div>
            <div class="stat-label">Nursing Staff</div>
        </div>

        <div class="card stat">
            <div class="stat-head">
                <div class="stat-icon c4">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </div>
                <span class="stat-trend"><?= $bCnt ?> beds</span>
            </div>
            <div class="stat-num"><?= $wCnt ?></div>
            <div class="stat-label">Wards &middot; <?= $cCnt ?> care units</div>
        </div>
    </div>
</div>

<div>
    <div class="section-head" style="margin-bottom:16px">
        <div>
            <h2>Quick actions</h2>
            <p>Jump straight into data entry or analytical reports</p>
        </div>
    </div>
    <div class="qa-grid">
        <a class="qa-card c-forms" href="forms.php">
            <div class="qa-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/><line x1="10" y1="9" x2="13" y2="9"/></svg>
            </div>
            <h3>Data Entry Forms</h3>
            <p>Add patients, register doctors and nurses, log medical history, manage ward and care unit assignments.</p>
            <span class="qa-arrow">
                Open forms
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </span>
        </a>

        <a class="qa-card c-reports" href="reports.php">
            <div class="qa-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <h3>Analytical Reports</h3>
            <p>Visualise occupancy, performance grades, ward distribution, doctor specialties, and patient&ndash;doctor relationships.</p>
            <span class="qa-arrow">
                Browse reports
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </span>
        </a>
    </div>
</div>

<div class="split">
    <div class="tbl-wrap">
        <div class="section-head">
            <div>
                <h2>Recent admissions</h2>
                <p>Latest medical history entries</p>
            </div>
            <a href="reports.php">View all</a>
        </div>
        <?php if (!empty($rec)): ?>
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Ward / Bed</th>
                        <th>Attending</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rec as $r): $pn = (int)$r['PNo']; ?>
                        <tr>
                            <td><b>P-<?= str_pad((string)$pn, 4, '0', STR_PAD_LEFT) ?></b></td>
                            <td><?= htmlspecialchars($r['Patient_Name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($r['WName'] ?? '-') ?> &middot; <span style="color:var(--text-2)">Bed <?= (int)$r['BNo'] ?></span></td>
                            <td><?= htmlspecialchars($r['Doctor_Name'] ?? 'Unassigned') ?></td>
                            <td>
                                <?php if (empty($r['EndDate'])): ?>
                                    <span class="badge warn">Active</span>
                                <?php else: ?>
                                    <span class="badge good">Discharged</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <h3>No records yet</h3>
                <p>Run the DDL and DML scripts to populate the database.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="list-wrap">
        <div class="section-head">
            <div>
                <h2>Wards</h2>
                <p>Distribution &amp; occupancy</p>
            </div>
        </div>
        <div class="list">
            <?php if (!empty($wd)): foreach ($wd as $w):
                $bd = (int)$w['Beds'];
                $pt = (int)$w['Pats'];
                $in = strtoupper(substr($w['WName'], 0, 2));
            ?>
                <div class="list-item">
                    <div class="li-av"><?= htmlspecialchars($in) ?></div>
                    <div class="li-info">
                        <b><?= htmlspecialchars($w['WName']) ?></b>
                        <span><?= htmlspecialchars($w['SName']) ?></span>
                    </div>
                    <div class="li-meta"><?= $pt ?>/<?= $bd ?> beds</div>
                </div>
            <?php endforeach; else: ?>
                <div class="empty">
                    <h3>No wards found</h3>
                    <p>Database appears empty.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
